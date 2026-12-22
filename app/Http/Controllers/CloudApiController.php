<?php

namespace App\Http\Controllers;

use App\Models\{BusinessUnit, Category, Course, CourseEnrollment, CourseLesson, CourseProgress, Customer, Employee, File, Message, Order, Product, Quote, Role, Service, ServiceRequest, User};
use App\Services\{FileService, OrderService, QuoteService, ServiceRequestService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Storage};
use Illuminate\Validation\Rule;

// Local database adapter for the API contract used by the deployed Worker UI.
class CloudApiController extends Controller
{
    private function staff(): bool
    {
        return in_array(Auth::user()?->role?->slug, ['super_admin', 'admin', 'manager', 'employee', 'attendant'], true);
    }

    private function admin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Acesso administrativo necessário.');
    }

    private function customer(): Customer
    {
        return Customer::firstOrCreate(['user_id' => Auth::id()], ['type' => 'individual', 'status' => 'active']);
    }

    public function catalog()
    {
        return response()->json([
            'products' => Product::where('status', 'active')->with('primaryImage')->orderByDesc('featured')->latest('id')->get()->map(function ($p) {
                return array_merge($p->only(['id','name','slug','description','short_description','price','stock_quantity','business_unit_id','category_id']), ['image' => $p->primaryImage?->path]);
            }),
            'courses' => Course::where('status','published')->latest('id')->get(['id','name','slug','description','short_description','price','duration_hours','level','thumbnail','business_unit_id']),
            'services' => Service::where('status','active')->orderBy('id')->get(['id','name','slug','description','short_description','base_price','pricing_type','business_unit_id']),
            'units' => BusinessUnit::where('status','active')->get(['id','name','slug']),
            'categories' => Category::all(['id','name','slug','type','business_unit_id']),
        ]);
    }

    public function course(string $slug)
    {
        $course = Course::where('slug',$slug)->where('status','published')->firstOrFail();
        return response()->json(['course' => $course->only(['id','name','slug','description','price','duration_hours','level','thumbnail']),
            'modules' => $course->modules()->where('status','active')->orderBy('sort_order')->with(['lessons' => fn ($q) => $q->where('status','active')->orderBy('sort_order')->select('id','course_module_id','title','duration_minutes')])->get(['id','course_id','title','sort_order'])]);
    }

    public function enrollments()
    {
        $this->admin();
        return response()->json(['enrollments' => CourseEnrollment::where('status','active')->whereHas('customer.user')->with(['customer.user','course'])->get()->map(fn ($e) => [
            'id'=>$e->id,'aluno_id'=>$e->customer_id,'nome'=>$e->customer->user->name,'email'=>strtolower($e->customer->user->email),
            'tipo'=>'aluno','status'=>'ativo','has_matricula'=>true,'matricula_status'=>'ativa',
            'matricula_codigo'=>'RAC-'.str_pad($e->id,5,'0',STR_PAD_LEFT),'curso_matriculado'=>$e->course?->name,
        ])]);
    }

    public function myCourses()
    {
        return response()->json(['courses' => CourseEnrollment::whereHas('customer',fn ($q) => $q->where('user_id',Auth::id()))->with('course')->latest('id')->get()->filter(fn ($e) => $e->course)->map(fn ($e) => array_merge(
            $e->course->only(['id','slug','name','description','thumbnail','duration_hours']),
            ['enrollment_id'=>$e->id,'enrollment_status'=>$e->status,'completed_lessons'=>CourseProgress::where('enrollment_id',$e->id)->where('completed',true)->count()]
        ))->values()]);
    }

    private function lessonEnrollment(int $id, bool $activeOnly = false): array
    {
        $lesson = CourseLesson::where('status','active')->with('module')->findOrFail($id);
        abort_unless($lesson->module?->status === 'active',403);
        $enrollment = CourseEnrollment::where('course_id',$lesson->module->course_id)
            ->whereIn('status',$activeOnly ? ['active'] : ['active','completed'])
            ->whereHas('customer',fn ($q) => $q->where('user_id',Auth::id()))->first();
        abort_unless($enrollment,403,'Matrícula ativa necessária.');
        return [$lesson,$enrollment];
    }

    public function lesson(int $id)
    {
        [$lesson] = $this->lessonEnrollment($id);
        return response()->json(['lesson'=>$lesson->only(['id','title','content','video_url','duration_minutes'])]);
    }

    public function progress(Request $request, int $id)
    {
        [, $enrollment] = $this->lessonEnrollment($id,true);
        $data = $request->validate(['completed'=>'sometimes|boolean','last_position'=>'sometimes|integer|min:0|max:86400']);
        $progress = CourseProgress::firstOrNew(['enrollment_id'=>$enrollment->id,'lesson_id'=>$id]);
        $progress->completed = $progress->completed || ($data['completed'] ?? false);
        if ($progress->completed && !$progress->completed_at) $progress->completed_at = now();
        $progress->last_position = $data['last_position'] ?? 0;
        $progress->save();
        return response()->json(['success'=>true]);
    }

    public function password(Request $request)
    {
        $data = $request->validate(['current_password'=>'required|current_password','password'=>'required|string|min:10|confirmed']);
        $request->user()->update(['password'=>Hash::make($data['password'])]);
        $this->logActivity('password_changed', User::class, $request->user()->id, "Palavra-passe alterada pelo próprio utilizador ({$request->user()->email}).");
        return response()->json(['success'=>true,'message'=>'Palavra-passe atualizada com sucesso!']);
    }

    private function generateTotpSecret(int $bytesLen = 20): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bytes = random_bytes($bytesLen);
        $bits = 0; $value = 0; $out = '';
        for ($i = 0; $i < strlen($bytes); $i++) {
            $value = ($value << 8) | ord($bytes[$i]);
            $bits += 8;
            while ($bits >= 5) {
                $out .= $alphabet[($value >> ($bits - 5)) & 31];
                $bits -= 5;
            }
        }
        if ($bits > 0) $out .= $alphabet[($value << (5 - $bits)) & 31];
        return $out;
    }

    private function verifyTotpCode(string $secret, string $code): bool
    {
        $clean = preg_replace('/\s+/', '', trim($code));
        if (!preg_match('/^\d{6}$/', $clean) || $secret === '') return false;
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $s = preg_replace('/[^A-Z2-7]/', '', strtoupper($secret));
        $bits = 0; $value = 0; $key = '';
        for ($i = 0; $i < strlen($s); $i++) {
            $idx = strpos($alphabet, $s[$i]);
            if ($idx === false) continue;
            $value = ($value << 5) | $idx;
            $bits += 5;
            if ($bits >= 8) {
                $key .= chr(($value >> ($bits - 8)) & 255);
                $bits -= 8;
            }
        }
        $step = (int) floor(time() / 30);
        for ($offset = -1; $offset <= 1; $offset++) {
            $counter = $step + $offset;
            $msg = pack('N*', 0, $counter);
            $sig = hash_hmac('sha1', $msg, $key, true);
            $pos = ord(substr($sig, -1)) & 15;
            $bin = ((ord($sig[$pos]) & 127) << 24)
                 | ((ord($sig[$pos + 1]) & 255) << 16)
                 | ((ord($sig[$pos + 2]) & 255) << 8)
                 | (ord($sig[$pos + 3]) & 255);
            if (str_pad((string) ($bin % 1000000), 6, '0', STR_PAD_LEFT) === $clean) {
                return true;
            }
        }
        return false;
    }

    public function twoFactorStatus(Request $request)
    {
        $u = $request->user();
        $isSuperAdmin = ($u->role?->slug ?? '') === 'super_admin';
        $allowTrust = !$isSuperAdmin;
        $trustedCount = 0;
        if ($allowTrust && \Illuminate\Support\Facades\Schema::hasTable('user_2fa_trusted_devices')) {
            $trustedCount = DB::table('user_2fa_trusted_devices')
                ->where('user_id', $u->id)
                ->where('expires_at', '>', now())
                ->count();
        }
        return response()->json([
            'success' => true,
            'enabled' => !is_null($u->two_factor_confirmed_at),
            'confirmed_at' => $u->two_factor_confirmed_at?->toIso8601String(),
            'trusted_devices_count' => $trustedCount,
            'can_trust_device' => $allowTrust,
            'trust_days' => $allowTrust ? 3 : 0,
            'email' => $u->email,
            'name' => $u->name,
        ]);
    }

    public function twoFactorRevokeDevices(Request $request)
    {
        $u = $request->user();
        if (\Illuminate\Support\Facades\Schema::hasTable('user_2fa_trusted_devices')) {
            DB::table('user_2fa_trusted_devices')->where('user_id', $u->id)->delete();
        }
        $this->logActivity('2fa_devices_revoked', User::class, $u->id, "Dispositivos confiáveis 2FA revogados por {$u->email}.");
        return response()->json([
            'success' => true,
            'message' => 'Todos os dispositivos confiáveis foram revogados! O próximo login exigirá código 2FA.',
        ])->withCookie(cookie()->forget('rachi_2fa_trusted', '/'));
    }

    public function twoFactorSetup(Request $request)
    {
        $u = $request->user();
        $raw = json_decode($request->getContent(), true);
        $data = is_array($raw) ? array_merge($request->all(), $raw) : $request->all();
        if (!is_null($u->two_factor_confirmed_at)) {
            $current = (string) ($data['current_password'] ?? '');
            if (!password_verify($current, $u->getAuthPassword())) {
                return response()->json(['success' => false, 'message' => 'Palavra-passe atual incorreta.'], 422);
            }
        }
        $secret = $this->generateTotpSecret();
        $request->session()->put('rachi_2fa_pending_secret', $secret);
        $uri = 'otpauth://totp/RACHI:' . rawurlencode($u->email) . '?secret=' . $secret . '&issuer=RACHI';
        return response()->json([
            'success' => true,
            'secret' => $secret,
            'otpauth_uri' => $uri,
            'email' => $u->email,
            'name' => $u->name,
            'reconfiguring' => !is_null($u->two_factor_confirmed_at),
        ]);
    }

    public function twoFactorConfirm(Request $request)
    {
        $u = $request->user();
        $raw = json_decode($request->getContent(), true);
        $data = is_array($raw) ? array_merge($request->all(), $raw) : $request->all();
        $code = (string) ($data['code'] ?? '');
        $secret = (string) $request->session()->get('rachi_2fa_pending_secret', '');
        if ($secret === '') {
            return response()->json(['success' => false, 'message' => 'Sessão de configuração 2FA expirada. Gere um novo QR Code.'], 400);
        }
        if (!$this->verifyTotpCode($secret, $code)) {
            return response()->json(['success' => false, 'message' => 'Código de 6 dígitos inválido.'], 422);
        }
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $codes = []; $hashes = [];
        for ($i = 0; $i < 8; $i++) {
            $b = random_bytes(8); $rc = '';
            for ($j = 0; $j < 8; $j++) {
                if ($j === 4) $rc .= '-';
                $rc .= $chars[ord($b[$j]) % strlen($chars)];
            }
            $codes[] = $rc;
            $hashes[] = hash('sha256', 'rc:' . $rc);
        }
        $u->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => json_encode($hashes),
            'two_factor_confirmed_at' => now(),
        ])->save();
        $request->session()->forget('rachi_2fa_pending_secret');
        $this->logActivity('2fa_configured', User::class, $u->id, "Autenticação 2FA (TOTP) configurada para {$u->email}.");
        return response()->json([
            'success' => true,
            'recovery_codes' => $codes,
            'confirmed_at' => $u->two_factor_confirmed_at?->toIso8601String(),
            'message' => 'Autenticação 2FA configurada com sucesso para a sua conta!',
        ]);
    }

    public function orders()
    {
        $query = Order::with('items')->latest('id');
        if (!Auth::user()->isAdmin()) $query->whereHas('customer',fn ($q) => $q->where('user_id',Auth::id()));
        return response()->json(['orders'=>$query->limit(200)->get()]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate(['items'=>'required|array|min:1|max:100','items.*.product_id'=>'required|integer|exists:products,id','items.*.quantity'=>'required|integer|min:1|max:1000']);
        $items = collect($data['items'])->groupBy('product_id')->map(fn ($group,$id) => ['product_id'=>(int)$id,'quantity'=>$group->sum('quantity')])->values()->all();
        $order = DB::transaction(function () use ($items) {
            $products = Product::whereIn('id',array_column($items,'product_id'))->where('status','active')->lockForUpdate()->get()->keyBy('id');
            foreach ($items as $item) {
                abort_unless(isset($products[$item['product_id']]),422,'Produto indisponível.');
                abort_if($products[$item['product_id']]->stock_quantity < $item['quantity'],409,'Estoque insuficiente.');
            }
            return app(OrderService::class)->createOrder($this->customer()->id,$products->first()->business_unit_id,$items,['payment_method'=>'multicaixa']);
        });
        return response()->json(['success'=>true,'message'=>'Pedido registado.','order'=>$order]);
    }

    public function paid(Request $request,int $id)
    {
        $this->admin();
        $data = $request->validate(['transaction_id'=>'nullable|string|max:255']);
        $order = Order::findOrFail($id);
        abort_if(in_array($order->status,['cancelled','refunded'],true),409);
        if ($order->payment_status !== 'paid') app(OrderService::class)->markAsPaid($order,$data['transaction_id'] ?? null);
        return response()->json(['success'=>true,'message'=>'Pagamento confirmado.']);
    }

    public function quotes()
    {
        $query = Quote::with('items')->latest('id');
        if (!Auth::user()->isAdmin()) $query->where(fn ($q) => $q->where('created_by',Auth::id())->orWhereHas('customer',fn ($c) => $c->where('user_id',Auth::id())));
        return response()->json(['quotes'=>$query->limit(200)->get()]);
    }

    public function createQuote(Request $request)
    {
        abort_unless($this->staff(),403);
        $data = $request->validate(['service_request_id'=>'required|integer','items'=>'required|array|min:1|max:100','items.*.description'=>'required|string|max:255','items.*.quantity'=>'required|integer|min:1|max:10000','items.*.unit_price'=>'required|numeric|min:0','discount'=>'nullable|numeric|min:0']);
        $service = $this->accessible($data['service_request_id']);
        $quote = app(QuoteService::class)->create(array_merge($data,['customer_id'=>$service->customer_id,'business_unit_id'=>$service->business_unit_id]),$data['items'],Auth::id());
        return response()->json(['success'=>true,'message'=>'Orçamento enviado.','quote'=>$quote]);
    }

    public function approveQuote(int $id)
    {
        $quote = Quote::findOrFail($id);
        abort_unless($quote->customer?->user_id === Auth::id(),403);
        abort_unless(in_array($quote->status,['sent','viewed'],true) && !$quote->isExpired(),409,'Orçamento indisponível para aprovação.');
        app(QuoteService::class)->approve($quote,$quote->customer_id);
        return response()->json(['success'=>true,'message'=>'Orçamento aprovado.']);
    }

    private function logActivity(string $action, ?string $modelType, ?int $modelId, string $description): void
    {
        try {
            DB::table('activity_logs')->insert([
                'user_id' => Auth::id() ?? 1,
                'action' => $action,
                'model_type' => $modelType,
                'model_id' => $modelId,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Silently continue if audit logging fails
        }
    }

    private function accessible(string|int $id): ServiceRequest
    {
        $service = is_numeric($id)
            ? ServiceRequest::findOrFail($id)
            : ServiceRequest::where('protocol', $id)->firstOrFail();
        $employee = Auth::user()?->employee;
        $staffAccess = $this->staff() && $employee && ($service->assigned_to === $employee->id || $service->business_unit_id === $employee->business_unit_id);
        abort_unless(Auth::user()?->isAdmin() || $staffAccess || $service->customer?->user_id === Auth::id(), 403);
        return $service;
    }

    public function createRequest(Request $request)
    {
        $request->merge(['business_unit_id'=>$request->input('unit_id', $request->input('business_unit_id',1))]);
        $data = $request->validate(['title'=>'required|string|max:255','description'=>'required|string|max:3000',
            'business_unit_id'=>['required','integer',Rule::exists('business_units','id')->where('status','active')->whereNull('deleted_at')],
            'service_id'=>'nullable|integer|exists:services,id','priority'=>'nullable|in:low,normal,high,urgent']);
        if (!empty($data['service_id'])) abort_unless(Service::where('business_unit_id',$data['business_unit_id'])->where('status','active')->find($data['service_id']),422);
        $service = app(ServiceRequestService::class)->create($data,$this->customer()->id,$data['business_unit_id']);
        return response()->json(['success'=>true,'message'=>'Solicitação registada.','request'=>$service]);
    }

    public function message(Request $request, string|int $id)
    {
        $service = $this->accessible($id);
        $data = $request->validate(['message'=>'required|string|max:3000']);
        $message = $service->messages()->create(['user_id'=>Auth::id(),'message'=>$data['message']]);
        return response()->json(['success'=>true,'message'=>array_merge($message->toArray(),['text'=>$message->message,'sender'=>Auth::user()->name,'is_staff'=>$this->staff(),'fromUser'=>!$this->staff()])]);
    }

    public function requestDetail(string|int $id)
    {
        $service = $this->accessible($id);
        $isInternal = $this->staff();
        $history = $service->statusHistories()->with('user')->orderByDesc('id')->get()
            ->filter(fn ($h) => $isInternal || !preg_match('/^Nota interna:/i', trim((string) $h->comment)))
            ->values()
            ->map(fn ($h) => [
                'id' => $h->id,
                'service_request_id' => $h->service_request_id,
                'user_id' => $h->user_id,
                'actor_name' => $h->user?->name,
                'old_status' => $h->old_status,
                'new_status' => $h->new_status,
                'comment' => $h->comment,
                'created_at' => $h->created_at,
            ]);
        return response()->json([
            'request' => $service,
            'history' => $history,
            'messages' => $service->messages()->with('user')->orderBy('id')->get()->map(fn ($m) => ['id'=>$m->id,'name'=>$m->user?->name,'message'=>$m->message,'created_at'=>$m->created_at]),
            'files' => $service->files()->get()->map(fn ($f) => ['id'=>$f->id,'name'=>$f->original_name,'mime_type'=>$f->mime_type])
        ]);
    }

    public function requestStatus(Request $request, string|int $id)
    {
        abort_unless($this->staff(), 403);
        $data = $request->validate([
            'status' => 'required|string',
            'comment' => 'nullable|string|max:1000'
        ]);
        $statusMap = [
            'novo' => 'new',
            'analise' => 'in_analysis',
            'em análise' => 'in_analysis',
            'aguardando' => 'waiting_customer',
            'ag. cliente' => 'waiting_customer',
            'orcamento' => 'quoted',
            'orçamento' => 'quoted',
            'aprovado' => 'approved',
            'execucao' => 'in_progress',
            'em execução' => 'in_progress',
            'revisao' => 'in_review',
            'em revisão' => 'in_review',
            'concluido' => 'completed',
            'concluído' => 'completed',
            'cancelado' => 'cancelled',
        ];
        $status = $statusMap[strtolower($data['status'])] ?? $data['status'];
        $service = $this->accessible($id);
        $stepRank = [
            'cancelled' => 0,
            'new' => 1,
            'in_analysis' => 2,
            'quoted' => 3,
            'waiting_customer' => 3,
            'approved' => 4,
            'in_progress' => 5,
            'in_review' => 5,
            'completed' => 6,
        ];
        if ($service->status === 'completed' && $status !== 'completed' && !$this->admin()) {
            return response()->json(['success' => false, 'message' => 'Apenas administradores podem reabrir uma solicitação concluída.'], 403);
        }
        $fromRank = $stepRank[$service->status] ?? 1;
        $toRank = $stepRank[$status] ?? 1;
        $isRegression = ($status === 'cancelled' && $service->status !== 'cancelled') || ($toRank < $fromRank);
        if ($isRegression && mb_strlen(trim((string) ($data['comment'] ?? ''))) < 5) {
            return response()->json(['success' => false, 'message' => 'Informe o motivo ou descrição (mín. 5 caracteres) para retroceder ou cancelar esta fase.'], 422);
        }
        app(ServiceRequestService::class)->updateStatus($service, $status, $data['comment'] ?? null, Auth::id());
        $history = $service->statusHistories()->with('user')->orderByDesc('id')->get()->map(fn ($h) => [
            'id' => $h->id,
            'service_request_id' => $h->service_request_id,
            'user_id' => $h->user_id,
            'actor_name' => $h->user?->name,
            'old_status' => $h->old_status,
            'new_status' => $h->new_status,
            'comment' => $h->comment,
            'created_at' => $h->created_at,
        ]);
        return response()->json(['success' => true, 'history' => $history, 'message' => 'Estado atualizado.']);
    }

    public function requestNote(Request $request, string|int $id)
    {
        abort_unless($this->staff(), 403);
        $data = $request->validate(['note' => 'required|string|max:2000']);
        $service = $this->accessible($id);
        $service->statusHistories()->create([
            'user_id' => Auth::id(),
            'old_status' => $service->status,
            'new_status' => $service->status,
            'comment' => 'Nota interna: ' . trim($data['note']),
            'created_at' => now(),
        ]);
        $history = $service->statusHistories()->with('user')->orderByDesc('id')->get()->map(fn ($h) => [
            'id' => $h->id,
            'service_request_id' => $h->service_request_id,
            'user_id' => $h->user_id,
            'actor_name' => $h->user?->name,
            'old_status' => $h->old_status,
            'new_status' => $h->new_status,
            'comment' => $h->comment,
            'created_at' => $h->created_at,
        ]);
        return response()->json(['success' => true, 'history' => $history, 'message' => 'Nota interna registada no histórico.']);
    }

    public function requestAssign(string|int $id)
    {
        abort_unless($this->staff(), 403);
        $employee = Auth::user()->employee;
        abort_unless($employee, 422, 'Utilizador sem perfil de funcionário.');
        app(ServiceRequestService::class)->assignToEmployee($this->accessible($id), $employee->id, Auth::id());
        return response()->json(['success' => true, 'message' => 'Atendimento atribuído.']);
    }

    public function upload(Request $request, string|int $id)
    {
        $service = $this->accessible($id);
        $request->validate(['file'=>'required|file|max:25600|mimes:jpg,jpeg,png,webp,pdf,docx,zip,ai,psd']);
        $file = app(FileService::class)->upload($request->file('file'),$service,Auth::id(),'local');
        $service->statusHistories()->create([
            'user_id' => Auth::id(),
            'old_status' => $service->status,
            'new_status' => $service->status,
            'comment' => 'Anexo enviado: ' . $file->original_name,
            'created_at' => now(),
        ]);
        $history = $service->statusHistories()->with('user')->orderByDesc('id')->get()->map(fn ($h) => [
            'id' => $h->id,
            'service_request_id' => $h->service_request_id,
            'user_id' => $h->user_id,
            'actor_name' => $h->user?->name,
            'old_status' => $h->old_status,
            'new_status' => $h->new_status,
            'comment' => $h->comment,
            'created_at' => $h->created_at,
        ]);
        return response()->json(['success'=>true,'file'=>['id'=>$file->id,'name'=>$file->original_name],'history'=>$history]);
    }

    public function file(int $id)
    {
        $file = File::findOrFail($id);
        abort_unless($file->fileable_type === ServiceRequest::class,404);
        $this->accessible($file->fileable_id);
        return Storage::disk($file->disk)->download($file->path,$file->original_name,['X-Content-Type-Options'=>'nosniff']);
    }

    public function stock()
    {
        abort_unless($this->staff(),403);
        return response()->json(['products'=>Product::orderBy('name')->get(['id','name','sku','stock_quantity','minimum_stock'])]);
    }

    public function users()
    {
        $this->admin();
        return response()->json([
            'success' => true,
            'roles' => Role::all(['id', 'name', 'slug', 'description']),
            'users' => User::withTrashed()->with(['role', 'customer', 'employee'])->latest('id')->get()->map(fn ($u) => formatAdminUserRecord($u)),
        ]);
    }

    public function createUser(Request $request)
    {
        $this->admin();
        $raw = json_decode($request->getContent(), true);
        $data = is_array($raw) ? array_merge($request->all(), $raw) : $request->all();
        $name = $data['nome'] ?? $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['telefone'] ?? $data['phone'] ?? null;
        $roleId = $data['role_id'] ?? null;
        $status = $data['status'] ?? 'active';
        $password = ($data['password'] ?? null) ?: '123456';

        if (!$name || !$email) {
            return response()->json(['success' => false, 'message' => 'Nome e e-mail são obrigatórios.'], 422);
        }

        if (User::where('email', $email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Este e-mail já se encontra registado no sistema.'], 409);
        }

        $role = $roleId ? Role::find($roleId) : Role::where('slug', 'customer')->first();
        if ($role && $role->slug === 'super_admin' && Auth::user()->role?->slug !== 'super_admin') {
            abort(403, 'Apenas Admin Master pode atribuir este perfil.');
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'role_id' => $role?->id ?? 1,
            'password' => Hash::make($password),
            'status' => $status,
            'email_verified_at' => now(),
        ]);

        if (in_array($role?->slug, ['customer', 'student'], true)) {
            Customer::firstOrCreate(['user_id' => $user->id], [
                'type' => 'individual',
                'phone' => $phone,
                'whatsapp' => $phone,
                'status' => 'active',
            ]);
        }

        $user->load(['role', 'customer', 'employee']);
        $formatted = formatAdminUserRecord($user);
        $this->logActivity('user_created', User::class, $user->id, "Utilizador {$user->name} ({$user->email}) criado com o perfil {$role?->name}.");

        return response()->json([
            'success' => true,
            'message' => "Utilizador {$user->name} criado com sucesso!",
            'user' => $formatted,
            'temp_password' => $password,
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $this->admin();
        $user = User::findOrFail($id);
        $currentUser = Auth::user();

        $raw = json_decode($request->getContent(), true);
        $data = is_array($raw) ? array_merge($request->all(), $raw) : $request->all();
        $name = $data['nome'] ?? $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['telefone'] ?? $data['phone'] ?? null;
        $roleId = $data['role_id'] ?? null;
        $status = $data['status'] ?? null;
        $password = $data['password'] ?? null;

        if ($user->id === $currentUser->id && (($roleId && (int)$roleId !== (int)$user->role_id) || ($status && $status !== 'active'))) {
            return response()->json(['success' => false, 'message' => 'Não pode remover o seu próprio acesso.'], 422);
        }

        if ($email && $email !== $user->email) {
            if (User::where('email', $email)->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Este e-mail já pertence a outro utilizador.'], 422);
            }
            $user->email = $email;
        }

        if ($name) $user->name = $name;
        if ($phone !== null) {
            $user->phone = $phone;
            if ($user->customer) $user->customer->update(['phone' => $phone]);
        }
        if ($roleId) {
            $role = Role::find($roleId);
            if ($role && $role->slug === 'super_admin' && $currentUser->role?->slug !== 'super_admin') {
                abort(403);
            }
            $user->role_id = $roleId;
        }
        if ($status) $user->status = $status;
        if (!empty($password)) {
            $user->password = Hash::make($password);
        }

        $user->save();
        $user->load(['role', 'customer', 'employee']);
        $formatted = formatAdminUserRecord($user);
        $this->logActivity('user_updated', User::class, $user->id, "Dados do utilizador {$user->name} ({$user->email}) atualizados.");

        return response()->json([
            'success' => true,
            'message' => 'Dados do utilizador atualizados com sucesso!',
            'user' => $formatted,
        ]);
    }

    public function toggleStatusUser($id)
    {
        $this->admin();
        $user = User::findOrFail($id);
        $currentUser = Auth::user();

        if ($user->id === $currentUser->id || $user->role?->slug === 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Utilizador protegido contra bloqueio.'], 403);
        }

        $current = strtolower($user->status ?? 'active');
        if (in_array($current, ['blocked', 'bloqueado', 'suspended'])) {
            $user->status = 'active';
            $msg = "O utilizador {$user->name} foi desbloqueado com sucesso!";
        } else {
            $user->status = 'blocked';
            $msg = "O utilizador {$user->name} foi bloqueado!";
        }

        $user->save();
        $user->load(['role', 'customer', 'employee']);
        $formatted = formatAdminUserRecord($user);
        $this->logActivity('status_changed', User::class, $user->id, "Estado do utilizador {$user->name} alterado para {$user->status}.");

        return response()->json([
            'success' => true,
            'message' => $msg,
            'user' => $formatted,
        ]);
    }

    public function resetPasswordUser(Request $request, $id)
    {
        $this->admin();
        $user = User::findOrFail($id);
        $raw = json_decode($request->getContent(), true);
        $password = $request->input('password') ?? ($raw['password'] ?? null) ?: 'Rachi@' . rand(1000, 9999);
        $user->password = Hash::make($password);
        $user->save();
        $this->logActivity('password_reset', User::class, $user->id, "Palavra-passe do utilizador {$user->name} redefinida pelo administrador.");

        return response()->json([
            'success' => true,
            'message' => "Palavra-passe de {$user->name} redefinida com sucesso!",
            'new_password' => $password,
        ]);
    }

    public function resetTwoFactorUser($id)
    {
        $this->admin();
        $currentUser = Auth::user();
        if ($currentUser->role?->slug !== 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Apenas um Super Administrador pode redefinir o 2FA de outro utilizador.'], 403);
        }
        $user = User::findOrFail($id);
        if ($user->id === $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'Para reconfigurar o seu próprio 2FA, utilize Configurações → Segurança & Conexões.'], 422);
        }
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
        try {
            DB::table('worker_sessions')->where('user_id', $user->id)->delete();
        } catch (\Throwable $e) {}
        $user->load(['role', 'customer', 'employee']);
        $this->logActivity('2fa_reset', User::class, $user->id, "2FA de {$user->name} ({$user->email}) limpo por {$currentUser->email}.");
        return response()->json([
            'success' => true,
            'user' => formatAdminUserRecord($user),
            'message' => "2FA de {$user->name} redefinido! No próximo login será exibido um novo QR Code exclusivo.",
        ]);
    }

    public function deleteUser($id)
    {
        $this->admin();
        $user = User::withTrashed()->findOrFail($id);
        $currentUser = Auth::user();

        if ($user->id === $currentUser->id || $user->id === 1 || in_array($user->email, ['admin@rachi.ao', 'casimirogundja@outlook.com']) || $user->role?->slug === 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Não é permitido excluir o Administrador Master do sistema por questões de segurança!'
            ], 403);
        }

        $name = $user->name;
        $customers = Customer::withTrashed()->where('user_id', $user->id)->get();
        foreach ($customers as $c) {
            $enrollmentIds = CourseEnrollment::where('customer_id', $c->id)->pluck('id');
            if ($enrollmentIds->isNotEmpty()) {
                CourseProgress::whereIn('enrollment_id', $enrollmentIds)->delete();
                CourseEnrollment::whereIn('id', $enrollmentIds)->delete();
            }
            $c->forceDelete();
        }
        Employee::where('user_id', $user->id)->delete();
        $user->forceDelete();

        $this->logActivity('user_deleted', User::class, (int)$id, "Utilizador {$name} excluído pelo administrador.");

        return response()->json([
            'success' => true,
            'message' => "O utilizador {$name} e todas as suas inscrições foram excluídos com sucesso!",
            'deleted_id' => (int)$id,
        ]);
    }

    public function adminEnrollments()
    {
        $this->admin();
        $enrollments = CourseEnrollment::whereHas('customer', function ($q) {
                $q->whereHas('user', function ($qu) {
                    $qu->whereNull('deleted_at');
                });
            })
            ->with(['customer.user', 'course'])
            ->latest('id')
            ->get()
            ->map(function ($e) {
                $completedLessons = (int) $e->progress()->where('completed', true)->count();
                $totalLessons = (int) CourseLesson::whereIn('course_module_id', \App\Models\CourseModule::where('course_id', $e->course_id)->pluck('id'))->count();
                $progressPct = $totalLessons > 0 ? min(100, (int) round(($completedLessons / $totalLessons) * 100)) : 0;
                return [
                    'id' => $e->id,
                    'aluno_id' => $e->customer_id,
                    'user_id' => $e->customer?->user_id,
                    'nome' => $e->customer?->user?->name ?? $e->customer?->name ?? 'Candidato',
                    'email' => $e->customer?->user?->email ?? '',
                    'telefone' => $e->customer?->phone ?? $e->customer?->whatsapp ?? 'Não informado',
                    'curso' => $e->course?->name ?? 'Formação RACHI',
                    'curso_slug' => $e->course?->slug ?? '',
                    'curso_id' => $e->course_id,
                    'status' => $e->status,
                    'completed_lessons' => $completedLessons,
                    'total_lessons' => $totalLessons,
                    'progress_pct' => $progressPct,
                    'data' => $e->created_at ? $e->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i'),
                    'codigo' => 'RAC-' . str_pad($e->id, 5, '0', STR_PAD_LEFT),
                ];
            });

        return response()->json(['success' => true, 'enrollments' => $enrollments]);
    }

    public function createEnrollment(Request $request)
    {
        $this->admin();
        $raw = json_decode($request->getContent(), true);
        $data = is_array($raw) ? array_merge($request->all(), $raw) : $request->all();

        $name = $data['name'] ?? $data['nome'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? $data['telefone'] ?? '+244 972 888 585';
        $courseId = $data['course_id'] ?? null;
        $status = $data['status'] ?? 'active';

        if (!$email || !$courseId) {
            return response()->json(['success' => false, 'message' => 'E-mail e Curso são obrigatórios.'], 422);
        }

        $course = Course::find($courseId);
        if (!$course) {
            return response()->json(['success' => false, 'message' => 'Curso inválido ou não encontrado.'], 422);
        }

        $user = !empty($data['user_id'])
            ? User::find($data['user_id'])
            : User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $name ?: explode('@', $email)[0],
                'email' => $email,
                'phone' => $phone,
                'role_id' => Role::where('slug', 'student')->first()?->id ?? 2,
                'password' => Hash::make('123456'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]);
        }

        $customer = Customer::firstOrCreate(['user_id' => $user->id], [
            'type' => 'individual',
            'phone' => $phone,
            'whatsapp' => $phone,
            'status' => 'active',
        ]);
        $customer->update(['phone' => $phone, 'whatsapp' => $phone]);

        $enrollment = CourseEnrollment::where('course_id', $courseId)
            ->where('customer_id', $customer->id)
            ->first();

        if ($enrollment && $enrollment->status !== 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Este utilizador já está inscrito neste curso.'], 409);
        }

        if ($enrollment) {
            $enrollment->update(['status' => $status, 'enrolled_at' => now()]);
        } else {
            $enrollment = CourseEnrollment::create([
                'course_id' => $courseId,
                'customer_id' => $customer->id,
                'status' => $status,
                'enrolled_at' => now(),
            ]);
        }

        $enrollment->load(['customer.user', 'course']);
        $codigo = 'RAC-' . str_pad($enrollment->id, 5, '0', STR_PAD_LEFT);
        $this->logActivity('enrollment_created', CourseEnrollment::class, $enrollment->id, "Matrícula {$codigo} criada para {$user->name} no curso {$course->name}.");

        return response()->json([
            'success' => true,
            'message' => 'Aluno matriculado com sucesso na RACHI Academy!',
            'enrollment' => [
                'id' => $enrollment->id,
                'aluno_id' => $enrollment->customer_id,
                'user_id' => $user->id,
                'nome' => $enrollment->customer?->user?->name ?? $user->name,
                'email' => $enrollment->customer?->user?->email ?? $user->email,
                'telefone' => $enrollment->customer?->phone ?? $phone,
                'curso' => $enrollment->course?->name ?? $course->name,
                'curso_slug' => $enrollment->course?->slug ?? $course->slug,
                'curso_id' => $enrollment->course_id,
                'status' => $enrollment->status,
                'data' => now()->format('d/m/Y H:i'),
                'codigo' => $codigo,
            ]
        ]);
    }

    public function updateEnrollmentStatus(Request $request, $id)
    {
        $this->admin();
        $enrollment = CourseEnrollment::with(['customer.user', 'course'])->findOrFail($id);
        $raw = json_decode($request->getContent(), true);
        $status = $request->input('status') ?? ($raw['status'] ?? 'active');
        $enrollment->status = $status;
        $enrollment->save();

        if ($enrollment->customer?->user && $status === 'active') {
            $enrollment->customer->user->update(['status' => 'active']);
            $this->ensureCustomerNotificationsTable();
            $u = $enrollment->customer->user;
            $courseName = $enrollment->course?->name ?? 'Formação RACHI Academy';
            DB::table('customer_notifications')->insert([
                'user_id' => $u->id,
                'client_email' => $u->email,
                'client_phone' => $enrollment->customer->phone ?: $enrollment->customer->whatsapp,
                'client_name' => $u->name,
                'unit_slug' => 'academy',
                'title' => "Matrícula Aprovada: {$courseName}",
                'message' => "A sua matrícula no curso \"{$courseName}\" foi aprovada! Já pode aceder às aulas e materiais no seu Portal do Cliente.",
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->logActivity('enrollment_status', CourseEnrollment::class, $enrollment->id, "Estado da matrícula #{$enrollment->id} alterado para {$status}.");

        return response()->json([
            'success' => true,
            'message' => $status === 'active' ? 'Matrícula aprovada! O aluno foi ativado com sucesso.' : 'Status da matrícula atualizado.',
            'enrollment' => [
                'id' => $enrollment->id,
                'status' => $enrollment->status,
            ]
        ]);
    }

    public function deleteEnrollment($id)
    {
        $this->admin();
        $enrollment = CourseEnrollment::findOrFail($id);
        $enrollment->progress()->delete();
        $enrollment->delete();
        $this->logActivity('enrollment_deleted', CourseEnrollment::class, (int)$id, "Matrícula #{$id} eliminada.");

        return response()->json([
            'success' => true,
            'message' => 'Registo de inscrição na RACHI Academy excluído com sucesso!'
        ]);
    }

    public function adminData(string $entity)
    {
        $this->admin();
        $items = match ($entity) {
            'employees' => Employee::with('user')->get()->map(fn ($e) => array_merge($e->only(['id','position','department','status']),['name'=>$e->user?->name,'email'=>$e->user?->email])),
            'customers' => Customer::with('user')->get()->map(fn ($c) => array_merge($c->only(['id','company_name','phone','status']),['name'=>$c->user?->name,'email'=>$c->user?->email])),
            'products' => Product::all(['id','name','sku','price','stock_quantity','minimum_stock','status']),
            'services' => Service::all(['id','name','base_price','status']),
            'courses', 'catalogcourses' => Course::all(['id','name','slug','price','status','duration_hours']),
            'contacts' => DB::table('worker_contacts')->latest('id')->limit(200)->get(),
            'audit' => DB::table('activity_logs as a')->leftJoin('users as u','u.id','=','a.user_id')->latest('a.id')->limit(100)->get(['a.id','a.action','a.description','a.created_at as data','u.name as autor','u.email as autor_email','a.ip_address']),
            'reports' => [['users'=>User::count(),'requests'=>ServiceRequest::count(),'enrollments'=>CourseEnrollment::count(),'revenue'=>Order::where('payment_status','paid')->sum('total')]],
            default => abort(404),
        };
        return response()->json(['items'=>$items]);
    }

    public function getAiSettings()
    {
        $this->admin();
        $defaults = ['globalPilot' => true, 'autoDraft' => true, 'model' => 'gemini-2.5-flash', 'apiKey' => '', 'hasApiKey' => false, 'systemPrompt' => '', 'channels' => (object) []];
        $row = \Illuminate\Support\Facades\Schema::hasTable('worker_settings') ? DB::table('worker_settings')->where('key', 'ai_agent_settings')->first() : null;
        if ($row && $row->value) {
            $parsed = json_decode($row->value, true);
            if (is_array($parsed)) {
                $defaults = array_merge($defaults, $parsed, ['hasApiKey' => !empty($parsed['apiKey']), 'apiKey' => '']);
            }
        }
        return response()->json(['success' => true, 'settings' => $defaults, 'updated_at' => $row->updated_at ?? null]);
    }

    public function saveAiSettings(Request $request)
    {
        $this->admin();
        if (!\Illuminate\Support\Facades\Schema::hasTable('worker_settings')) {
            DB::statement('CREATE TABLE IF NOT EXISTS worker_settings (key TEXT PRIMARY KEY, value TEXT, updated_at TEXT)');
        }
        $existing = DB::table('worker_settings')->where('key', 'ai_agent_settings')->first();
        $existingKey = $existing && $existing->value ? (json_decode($existing->value, true)['apiKey'] ?? '') : '';
        $payload = [
            'globalPilot' => $request->boolean('globalPilot', true),
            'autoDraft' => $request->boolean('autoDraft', false),
            'model' => (string) $request->input('model', 'gemini-2.5-flash'),
            'apiKey' => ((string) $request->input('apiKey', '')) ?: $existingKey,
            'systemPrompt' => (string) $request->input('systemPrompt', ''),
            'channels' => is_array($request->input('channels')) ? $request->input('channels') : [],
        ];
        DB::table('worker_settings')->updateOrInsert(
            ['key' => 'ai_agent_settings'],
            ['value' => json_encode($payload), 'updated_at' => now()->toDateTimeString()]
        );
        return response()->json(['success' => true, 'settings' => array_merge($payload, ['hasApiKey' => !empty($payload['apiKey']), 'apiKey' => ''])]);
    }

    public function updateCustomerCategory(Request $request, $id)
    {
        $this->admin();
        $customer = Customer::findOrFail($id);
        $cat = trim((string) $request->input('category', ''));
        if ($cat !== '' && \Illuminate\Support\Facades\Schema::hasColumn('customers', 'segment')) {
            $customer->segment = $cat;
            $customer->save();
        }
        return response()->json(['success' => true, 'customer' => $customer]);
    }

    public function deleteRequest($id)
    {
        $this->admin();
        $req = ServiceRequest::findOrFail($id);
        $req->delete();
        return response()->json(['success' => true]);
    }

    public function updateTecOrderStatus(Request $request, $id)
    {
        $this->admin();
        $order = Order::findOrFail($id);
        $status = (string) $request->input('status', $order->status);
        $order->status = $status;
        if ($request->filled('payment_status')) {
            $order->payment_status = (string) $request->input('payment_status');
        }
        $order->save();
        return response()->json(['success' => true, 'order' => $order]);
    }

    private function formatAdminService(Service $s): array
    {
        $priceNum = (float) ($s->base_price ?? 0);
        return [
            'id' => $s->id,
            'nome' => $s->name,
            'codigo' => $s->slug ? strtoupper(substr($s->slug, 0, 18)) : 'SRV-' . $s->id,
            'descricao' => $s->short_description ?: ($s->description ?: 'Serviço profissional disponibilizado pela RACHI.'),
            'categoria' => strtoupper($s->businessUnit?->name ?? 'TECNOLOGIA & SOFTWARE'),
            'business_unit_id' => (int) ($s->business_unit_id ?? 1),
            'precoBase' => 'AOA ' . number_format($priceNum, 2, ',', '.'),
            'valorNum' => $priceNum,
            'prazo' => $s->estimated_days ? ($s->estimated_days . ' dias') : 'Sob consulta',
            'estimated_days' => $s->estimated_days ? (int) $s->estimated_days : null,
            'status' => $s->status === 'active' ? 'Ativo' : 'Inativo',
            'icon' => 'layers',
        ];
    }

    public function adminServices()
    {
        $this->admin();
        $services = Service::with('businessUnit')->latest('id')->get()->map(fn (Service $s) => $this->formatAdminService($s));
        return response()->json(['success' => true, 'services' => $services]);
    }

    public function createAdminService(Request $request)
    {
        $this->admin();
        $name = trim((string) $request->input('name', $request->input('nome', '')));
        abort_if($name === '', 422, 'Nome do serviço é obrigatório.');
        $rawPrice = preg_replace('/[^\d.,]/', '', (string) $request->input('precoBase', $request->input('base_price', $request->input('preco', '0'))));
        $normalizedPrice = str_replace(',', '.', str_replace('.', '', $rawPrice));
        $priceNum = is_numeric($request->input('valorNum')) ? (float) $request->input('valorNum') : (is_numeric($normalizedPrice) ? (float) $normalizedPrice : 0);
        $estDaysRaw = preg_replace('/[^0-9]/', '', (string) $request->input('estimated_days', $request->input('prazo', '')));
        $desc = trim((string) $request->input('short_description', $request->input('descricao', 'Serviço profissional disponibilizado pela RACHI.')));
        $service = Service::create([
            'business_unit_id' => (int) $request->input('business_unit_id', 1),
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . random_int(100, 999),
            'description' => $desc,
            'short_description' => mb_substr($desc, 0, 250),
            'base_price' => max(0, $priceNum),
            'estimated_days' => $estDaysRaw !== '' ? (int) $estDaysRaw : null,
            'status' => $request->input('status', 'active'),
        ])->load('businessUnit');
        $this->logActivity('service_created', Service::class, $service->id, "Serviço '{$name}' criado no catálogo.");
        return response()->json(['success' => true, 'service' => $this->formatAdminService($service)]);
    }

    public function updateAdminService(Request $request, $id)
    {
        $this->admin();
        $service = Service::findOrFail($id);
        $name = $request->input('name', $request->input('nome'));
        $desc = $request->input('short_description', $request->input('descricao'));
        $rawPrice = $request->input('precoBase', $request->input('base_price', $request->input('preco')));
        $priceNum = null;
        if (is_numeric($request->input('valorNum'))) {
            $priceNum = max(0, (float) $request->input('valorNum'));
        } elseif ($rawPrice !== null) {
            $clean = str_replace(',', '.', str_replace('.', '', preg_replace('/[^\d.,]/', '', (string) $rawPrice)));
            if (is_numeric($clean)) $priceNum = max(0, (float) $clean);
        }
        $estDays = $service->estimated_days;
        if ($request->has('estimated_days') || $request->has('prazo')) {
            $estDaysRaw = preg_replace('/[^0-9]/', '', (string) $request->input('estimated_days', $request->input('prazo', '')));
            $estDays = $estDaysRaw !== '' ? (int) $estDaysRaw : null;
        }
        $service->fill(array_filter([
            'business_unit_id' => $request->filled('business_unit_id') ? (int) $request->input('business_unit_id') : null,
            'name' => $name,
            'description' => $desc,
            'short_description' => $desc !== null ? mb_substr((string) $desc, 0, 250) : null,
            'base_price' => $priceNum,
            'status' => $request->input('status'),
        ], fn ($v) => $v !== null));
        $service->estimated_days = $estDays;
        $service->save();
        $service->load('businessUnit');
        $this->logActivity('service_updated', Service::class, $service->id, "Serviço '{$service->name}' atualizado.");
        return response()->json(['success' => true, 'service' => $this->formatAdminService($service)]);
    }

    public function toggleAdminServiceStatus($id)
    {
        $this->admin();
        $service = Service::findOrFail($id);
        $service->status = $service->status === 'active' ? 'inactive' : 'active';
        $service->save();
        $this->logActivity('service_toggled', Service::class, $service->id, "Serviço '{$service->name}' alterado para {$service->status}.");
        return response()->json(['success' => true, 'status' => $service->status === 'active' ? 'Ativo' : 'Inativo', 'service' => $this->formatAdminService($service->load('businessUnit'))]);
    }

    public function deleteAdminService($id)
    {
        $this->admin();
        $service = Service::findOrFail($id);
        $name = $service->name;
        $service->delete();
        $this->logActivity('service_deleted', Service::class, (int) $id, "Serviço '{$name}' removido.");
        return response()->json(['success' => true]);
    }

    public function syncOfficialServices()
    {
        $this->admin();
        $units = BusinessUnit::pluck('id', 'slug');
        $sources = [
            'tec' => \App\Http\Controllers\Public\BusinessUnitController::getRawTecServices(),
            'print' => \App\Http\Controllers\Public\BusinessUnitController::getRawPrintServices(),
            'capital' => \App\Http\Controllers\Public\BusinessUnitController::getRawCapitalServices(),
            'academy' => [
                ['slug' => 'academy-mini-curso-institucional', 'title' => 'Mini-curso Institucional — 2 dias (16h)', 'short_desc' => 'Formação intensiva prática de 16 horas em Engenharia Social, Segurança e Gestão para equipas.', 'full_desc' => 'Formação intensiva prática de 16 horas em Engenharia Social, Segurança e Gestão para equipas.', 'starting_price' => '100.000 Kz', 'prazo' => '2 dias'],
                ['slug' => 'academy-formacao-in-company', 'title' => 'Formação In-Company Personalizada', 'short_desc' => 'Programa corporativo sob medida ministrado nas instalações da empresa ou online com certificação RACHI Academy.', 'full_desc' => 'Programa corporativo sob medida ministrado nas instalações da empresa ou online com certificação RACHI Academy.', 'starting_price' => '250.000 Kz', 'prazo' => '5 dias'],
            ],
        ];
        $createdCount = 0;
        foreach ($sources as $unitSlug => $items) {
            $unitId = (int) ($units[$unitSlug] ?? match ($unitSlug) { 'tec' => 1, 'print' => 2, 'capital' => 4, default => 1 });
            foreach ($items as $item) {
                $slug = $item['slug'] ?? null;
                if (!$slug || Service::withTrashed()->where('slug', $slug)->exists()) {
                    continue;
                }
                $priceDigits = preg_replace('/[^\d.,]/', '', (string) ($item['starting_price'] ?? '0'));
                $priceNorm = str_replace(',', '.', str_replace('.', '', $priceDigits));
                $priceVal = is_numeric($priceNorm) ? (float) $priceNorm : 0;
                $daysMatch = [];
                $estDays = preg_match('/(\d+)/', (string) ($item['prazo'] ?? ''), $daysMatch) ? (int) $daysMatch[1] : null;
                Service::create([
                    'business_unit_id' => $unitId,
                    'name' => $item['title'],
                    'slug' => $slug,
                    'short_description' => $item['short_desc'] ?? null,
                    'description' => $item['full_desc'] ?? ($item['short_desc'] ?? null),
                    'base_price' => $priceVal,
                    'estimated_days' => $estDays,
                    'status' => 'active',
                ]);
                $createdCount++;
            }
        }
        $this->logActivity('services_synced', Service::class, null, "Sincronização dos 19 serviços oficiais concluída ({$createdCount} adicionados).");
        $services = Service::with('businessUnit')->latest('id')->get()->map(fn (Service $s) => $this->formatAdminService($s));
        return response()->json([
            'success' => true,
            'added' => $createdCount,
            'message' => $createdCount > 0 ? "{$createdCount} serviços oficiais sincronizados com sucesso!" : 'Todos os 19 serviços oficiais já estavam sincronizados.',
            'services' => $services,
        ]);
    }

    public function adminComplaints()
    {
        $this->admin();
        if (!\Illuminate\Support\Facades\Schema::hasTable('complaints_reports')) {
            return response()->json(['success' => true, 'complaints' => []]);
        }
        $items = DB::table('complaints_reports')->orderByDesc('id')->limit(200)->get();
        return response()->json(['success' => true, 'complaints' => $items]);
    }

    public function updateAdminComplaint(Request $request, $id)
    {
        $this->admin();
        abort_unless(\Illuminate\Support\Facades\Schema::hasTable('complaints_reports'), 404, 'Tabela de ouvidoria indisponível.');
        $existing = DB::table('complaints_reports')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Registo de ouvidoria não encontrado.');

        $allowed = ['recebido', 'em_analise', 'respondido', 'resolvido', 'arquivado'];
        $nextStatus = in_array((string) $request->input('status'), $allowed, true) ? (string) $request->input('status') : $existing->status;
        $notes = $request->has('response_notes') ? trim((string) $request->input('response_notes')) : $existing->response_notes;

        DB::table('complaints_reports')->where('id', (int) $id)->update([
            'status' => $nextStatus,
            'response_notes' => $notes !== '' ? $notes : null,
            'responded_at' => $notes !== '' ? now() : $existing->responded_at,
            'updated_at' => now(),
        ]);
        $updated = DB::table('complaints_reports')->where('id', (int) $id)->first();
        $this->logActivity('complaint_updated', 'ComplaintReport', (int) $id, "Ouvidoria #{$existing->protocol} atualizada para '{$nextStatus}'.");

        return response()->json([
            'success' => true,
            'message' => "Protocolo {$existing->protocol} atualizado com sucesso!",
            'complaint' => $updated,
        ]);
    }

    public function deleteAdminComplaint($id)
    {
        $this->admin();
        abort_unless(\Illuminate\Support\Facades\Schema::hasTable('complaints_reports'), 404, 'Tabela de ouvidoria indisponível.');
        $existing = DB::table('complaints_reports')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Registo de ouvidoria não encontrado.');
        DB::table('complaints_reports')->where('id', (int) $id)->delete();
        $this->logActivity('complaint_deleted', 'ComplaintReport', (int) $id, "Ouvidoria #{$existing->protocol} removida.");
        return response()->json(['success' => true, 'message' => "Protocolo {$existing->protocol} removido."]);
    }

    private function ensureOperationsTable(): void
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('unit_operations')) {
            return;
        }
        \Illuminate\Support\Facades\Schema::create('unit_operations', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('unit_slug', 30)->index();
            $table->string('module', 60)->index();
            $table->string('title', 255);
            $table->string('client_name', 255)->nullable();
            $table->string('service_type', 160)->nullable();
            $table->string('stage', 80)->default('Novo');
            $table->string('due_date', 40)->nullable();
            $table->decimal('amount', 14, 2)->nullable();
            $table->string('status', 40)->default('Ativo');
            $table->text('notes')->nullable();
            $table->text('meta_json')->nullable();
            $table->timestamps();
        });
    }

    public function adminOperations(Request $request)
    {
        $this->admin();
        $this->ensureOperationsTable();
        $q = DB::table('unit_operations')->orderByDesc('id');
        if ($request->filled('unit')) {
            $q->where('unit_slug', (string) $request->query('unit'));
        }
        if ($request->filled('module')) {
            $q->where('module', (string) $request->query('module'));
        }
        $items = $q->limit(300)->get()->map(function ($row) {
            $row->meta = $row->meta_json ? (json_decode($row->meta_json, true) ?: []) : [];
            return $row;
        });
        return response()->json(['success' => true, 'operations' => $items]);
    }

    public function createAdminOperation(Request $request)
    {
        $this->admin();
        $this->ensureOperationsTable();
        $title = trim((string) $request->input('title', ''));
        abort_if($title === '', 422, 'O título do registo operacional é obrigatório.');
        $unitSlug = in_array((string) $request->input('unit_slug'), ['tec', 'print', 'academy', 'capital'], true) ? (string) $request->input('unit_slug') : 'capital';
        $module = trim((string) $request->input('module', 'geral')) ?: 'geral';
        $amountRaw = $request->input('amount');
        $amount = ($amountRaw !== null && $amountRaw !== '') ? (float) preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string) $amountRaw)) : null;
        $meta = $request->input('meta');
        $id = DB::table('unit_operations')->insertGetId([
            'unit_slug' => $unitSlug,
            'module' => $module,
            'title' => $title,
            'client_name' => trim((string) $request->input('client_name', '')) ?: null,
            'service_type' => trim((string) $request->input('service_type', '')) ?: null,
            'stage' => trim((string) $request->input('stage', 'Em Andamento')) ?: 'Em Andamento',
            'due_date' => trim((string) $request->input('due_date', '')) ?: null,
            'amount' => $amount,
            'status' => trim((string) $request->input('status', 'Ativo')) ?: 'Ativo',
            'notes' => trim((string) $request->input('notes', '')) ?: null,
            'meta_json' => is_array($meta) ? json_encode($meta) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $row = DB::table('unit_operations')->where('id', $id)->first();
        $row->meta = $row->meta_json ? (json_decode($row->meta_json, true) ?: []) : [];
        $this->logActivity('operation_created', 'UnitOperation', (int) $id, "Operação '{$title}' criada ({$unitSlug}/{$module}).");
        return response()->json(['success' => true, 'operation' => $row, 'message' => "Registo '{$title}' guardado com sucesso!"]);
    }

    public function updateAdminOperation(Request $request, $id)
    {
        $this->admin();
        $this->ensureOperationsTable();
        $existing = DB::table('unit_operations')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Registo operacional não encontrado.');
        $title = trim((string) $request->input('title', $existing->title));
        abort_if($title === '', 422, 'O título é obrigatório.');
        $amount = $existing->amount;
        if ($request->has('amount')) {
            $raw = $request->input('amount');
            $amount = ($raw !== null && $raw !== '') ? (float) preg_replace('/[^0-9.]/', '', str_replace(',', '.', (string) $raw)) : null;
        }
        $metaJson = $existing->meta_json;
        if ($request->has('meta')) {
            $metaJson = is_array($request->input('meta')) ? json_encode($request->input('meta')) : null;
        }
        DB::table('unit_operations')->where('id', (int) $id)->update([
            'module' => trim((string) $request->input('module', $existing->module)) ?: $existing->module,
            'title' => $title,
            'client_name' => $request->has('client_name') ? (trim((string) $request->input('client_name')) ?: null) : $existing->client_name,
            'service_type' => $request->has('service_type') ? (trim((string) $request->input('service_type')) ?: null) : $existing->service_type,
            'stage' => trim((string) $request->input('stage', $existing->stage)) ?: $existing->stage,
            'due_date' => $request->has('due_date') ? (trim((string) $request->input('due_date')) ?: null) : $existing->due_date,
            'amount' => $amount,
            'status' => trim((string) $request->input('status', $existing->status)) ?: $existing->status,
            'notes' => $request->has('notes') ? (trim((string) $request->input('notes')) ?: null) : $existing->notes,
            'meta_json' => $metaJson,
            'updated_at' => now(),
        ]);
        $row = DB::table('unit_operations')->where('id', (int) $id)->first();
        $row->meta = $row->meta_json ? (json_decode($row->meta_json, true) ?: []) : [];
        if ($request->boolean('notify_client') && $row->stage !== $existing->stage) {
            $this->ensureCustomerNotificationsTable();
            $m = is_array($row->meta) ? $row->meta : [];
            $cEmail = trim((string) ($m['client_email'] ?? '')) ?: null;
            $cPhone = trim((string) ($m['client_phone'] ?? '')) ?: null;
            $cName = $row->client_name ?: null;
            $uId = isset($m['user_id']) && is_numeric($m['user_id']) ? (int) $m['user_id'] : null;
            if (!$uId && $cEmail) {
                $uFound = User::whereRaw('LOWER(email) = ?', [strtolower($cEmail)])->first();
                if ($uFound) $uId = $uFound->id;
            }
            if ($uId || $cEmail || $cName) {
                DB::table('customer_notifications')->insert([
                    'user_id' => $uId,
                    'client_email' => $cEmail,
                    'client_phone' => $cPhone,
                    'client_name' => $cName,
                    'unit_slug' => $row->unit_slug ?: 'print',
                    'title' => "Produção atualizada: {$row->title}",
                    'message' => "O seu trabalho \"{$row->title}\" avançou para a etapa \"{$row->stage}\"." . ($row->due_date ? " Prazo previsto: {$row->due_date}." : ''),
                    'operation_id' => (int) $row->id,
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        $this->logActivity('operation_updated', 'UnitOperation', (int) $id, "Operação '{$title}' atualizada.");
        return response()->json(['success' => true, 'operation' => $row, 'message' => "Registo '{$title}' atualizado!"]);
    }

    public function deleteAdminOperation($id)
    {
        $this->admin();
        $this->ensureOperationsTable();
        $existing = DB::table('unit_operations')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Registo operacional não encontrado.');
        DB::table('unit_operations')->where('id', (int) $id)->delete();
        $this->logActivity('operation_deleted', 'UnitOperation', (int) $id, "Operação '{$existing->title}' removida.");
        return response()->json(['success' => true, 'message' => "Registo '{$existing->title}' removido."]);
    }

    public function courseCurriculum($id)
    {
        $this->admin();
        $course = Course::with(['modules.lessons'])->findOrFail((int) $id);
        return response()->json(['success' => true, 'course' => ['id' => $course->id, 'name' => $course->name], 'modules' => $course->modules]);
    }

    public function createCourseModule(Request $request, $id)
    {
        $this->admin();
        $course = Course::findOrFail((int) $id);
        $title = trim((string) $request->input('title', ''));
        abort_if($title === '', 422, 'O título do módulo é obrigatório.');
        $sort = ((int) \App\Models\CourseModule::where('course_id', $course->id)->max('sort_order')) + 1;
        $mod = \App\Models\CourseModule::create([
            'course_id' => $course->id,
            'title' => $title,
            'description' => trim((string) $request->input('description', '')) ?: null,
            'sort_order' => $sort,
        ]);
        $mod->setRelation('lessons', collect());
        return response()->json(['success' => true, 'module' => $mod, 'message' => "Módulo '{$title}' adicionado!"]);
    }

    public function updateCourseModule(Request $request, $id)
    {
        $this->admin();
        $mod = \App\Models\CourseModule::findOrFail((int) $id);
        $title = trim((string) $request->input('title', $mod->title));
        abort_if($title === '', 422, 'O título do módulo é obrigatório.');
        $mod->update([
            'title' => $title,
            'description' => $request->has('description') ? (trim((string) $request->input('description', '')) ?: null) : $mod->description,
        ]);
        return response()->json(['success' => true, 'module' => $mod->fresh('lessons'), 'message' => "Módulo '{$title}' atualizado!"]);
    }

    public function deleteCourseModule($id)
    {
        $this->admin();
        $mod = \App\Models\CourseModule::findOrFail((int) $id);
        CourseLesson::where('course_module_id', $mod->id)->delete();
        $mod->delete();
        return response()->json(['success' => true, 'message' => 'Módulo e aulas removidos com sucesso.']);
    }

    public function createCourseLesson(Request $request, $id)
    {
        $this->admin();
        $mod = \App\Models\CourseModule::findOrFail((int) $id);
        $title = trim((string) $request->input('title', ''));
        abort_if($title === '', 422, 'O título da aula é obrigatório.');
        $sort = ((int) CourseLesson::where('course_module_id', $mod->id)->max('sort_order')) + 1;
        $lesson = CourseLesson::create([
            'course_module_id' => $mod->id,
            'title' => $title,
            'content' => trim((string) $request->input('content', '')) ?: null,
            'video_url' => trim((string) $request->input('video_url', '')) ?: null,
            'duration_minutes' => (int) $request->input('duration_minutes', 20) ?: 20,
            'sort_order' => $sort,
        ]);
        return response()->json(['success' => true, 'lesson' => $lesson, 'message' => "Aula '{$title}' adicionada!"]);
    }

    public function updateCourseLesson(Request $request, $id)
    {
        $this->admin();
        $lesson = CourseLesson::findOrFail((int) $id);
        $title = trim((string) $request->input('title', $lesson->title));
        abort_if($title === '', 422, 'O título da aula é obrigatório.');
        $lesson->update([
            'title' => $title,
            'content' => $request->has('content') ? (trim((string) $request->input('content', '')) ?: null) : $lesson->content,
            'video_url' => $request->has('video_url') ? (trim((string) $request->input('video_url', '')) ?: null) : $lesson->video_url,
            'duration_minutes' => $request->has('duration_minutes') ? ((int) $request->input('duration_minutes', 20) ?: 20) : $lesson->duration_minutes,
        ]);
        return response()->json(['success' => true, 'lesson' => $lesson->fresh(), 'message' => "Aula '{$title}' atualizada!"]);
    }

    public function deleteCourseLesson($id)
    {
        $this->admin();
        CourseLesson::findOrFail((int) $id)->delete();
        return response()->json(['success' => true, 'message' => 'Aula removida com sucesso.']);
    }

    private function ensureCustomerNotificationsTable(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('customer_notifications')) {
            \Illuminate\Support\Facades\Schema::create('customer_notifications', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('client_email', 255)->nullable()->index();
                $table->string('client_phone', 40)->nullable();
                $table->string('client_name', 255)->nullable();
                $table->string('unit_slug', 30)->default('geral');
                $table->string('title', 255);
                $table->text('message');
                $table->string('attachment_url', 500)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->unsignedBigInteger('operation_id')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        } else {
            foreach (['client_phone', 'attachment_url', 'attachment_name'] as $col) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('customer_notifications', $col)) {
                    \Illuminate\Support\Facades\Schema::table('customer_notifications', function (\Illuminate\Database\Schema\Blueprint $table) use ($col) {
                        $table->string($col, $col === 'attachment_url' ? 500 : 255)->nullable();
                    });
                }
            }
        }
        if (!\Illuminate\Support\Facades\Schema::hasTable('notification_attachments')) {
            \Illuminate\Support\Facades\Schema::create('notification_attachments', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('mime_type', 120)->default('application/octet-stream');
                $table->longText('content_base64');
                $table->timestamps();
            });
        }
    }

    public function uploadNotificationFile(Request $request)
    {
        $this->admin();
        $this->ensureCustomerNotificationsTable();
        $file = $request->file('file');
        abort_if(!$file || !$file->isValid(), 422, 'Selecione um ficheiro válido (máx. 10 MB).');
        $ext = strtolower($file->getClientOriginalExtension());
        abort_unless(in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'docx', 'zip'], true), 422, 'Formato não permitido (use PDF, JPG, PNG, WEBP, DOCX ou ZIP).');
        abort_if($file->getSize() > 10 * 1024 * 1024, 422, 'O ficheiro excede o limite de 10 MB.');
        $name = mb_substr($file->getClientOriginalName(), 0, 255);
        $id = DB::table('notification_attachments')->insertGetId([
            'name' => $name,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'content_base64' => base64_encode(file_get_contents($file->getRealPath())),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json([
            'success' => true,
            'attachment_url' => '/api/my/notifications/file/' . $id,
            'attachment_name' => $name,
        ]);
    }

    public function downloadNotificationFile(Request $request, $id)
    {
        $this->ensureCustomerNotificationsTable();
        $att = DB::table('notification_attachments')->where('id', (int) $id)->first();
        abort_unless($att, 404, 'Documento não encontrado.');
        $raw = base64_decode($att->content_base64);
        return response($raw, 200, [
            'Content-Type' => $att->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . str_replace('"', '', $att->name) . '"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function sendCustomerNotification(Request $request)
    {
        $this->admin();
        $this->ensureCustomerNotificationsTable();
        $title = trim((string) $request->input('title', ''));
        $message = trim((string) $request->input('message', ''));
        abort_if($title === '' || $message === '', 422, 'Título e mensagem da notificação são obrigatórios.');
        $clientEmail = strtolower(trim((string) $request->input('client_email', ''))) ?: null;
        $clientPhone = trim((string) $request->input('client_phone', '')) ?: null;
        $clientName = trim((string) $request->input('client_name', '')) ?: null;
        $attachmentUrl = trim((string) $request->input('attachment_url', '')) ?: null;
        $attachmentName = trim((string) $request->input('attachment_name', '')) ?: null;
        $unitSlug = in_array((string) $request->input('unit_slug'), ['tec', 'print', 'academy', 'capital'], true) ? (string) $request->input('unit_slug') : 'geral';
        $operationId = $request->filled('operation_id') ? (int) $request->input('operation_id') : null;

        $userId = null;
        if ($clientEmail) {
            $uObj = User::whereRaw('LOWER(email) = ?', [$clientEmail])->first();
            if ($uObj) {
                $userId = $uObj->id;
                if (!$clientPhone) $clientPhone = $uObj->phone ?: ($uObj->customer?->whatsapp ?: $uObj->customer?->phone);
            }
        }
        if (!$userId && $clientName) {
            $uObj = User::whereRaw('LOWER(name) = ?', [strtolower($clientName)])->first();
            if ($uObj) {
                $userId = $uObj->id;
                if (!$clientPhone) $clientPhone = $uObj->phone ?: ($uObj->customer?->whatsapp ?: $uObj->customer?->phone);
            } else {
                $cust = Customer::whereRaw('LOWER(company_name) = ?', [strtolower($clientName)])->first();
                if ($cust) {
                    $userId = $cust->user_id;
                    if (!$clientPhone) $clientPhone = $cust->whatsapp ?: $cust->phone;
                }
            }
        }

        $id = DB::table('customer_notifications')->insertGetId([
            'user_id' => $userId,
            'client_email' => $clientEmail,
            'client_phone' => $clientPhone,
            'client_name' => $clientName,
            'unit_slug' => $unitSlug,
            'title' => $title,
            'message' => $message,
            'attachment_url' => $attachmentUrl,
            'attachment_name' => $attachmentName,
            'operation_id' => $operationId,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $row = DB::table('customer_notifications')->where('id', $id)->first();
        $digits = preg_replace('/\D/', '', (string) $clientPhone);
        $waUrl = null;
        if (strlen($digits) >= 9) {
            $full = str_starts_with($digits, '244') ? $digits : ('244' . $digits);
            $waMsg = "Olá" . ($clientName ? " {$clientName}" : "") . "! *RACHI — {$title}*\n\n{$message}\n\nAcompanhe no seu Portal do Cliente: https://rachi.ao/cliente/dashboard";
            $waUrl = 'https://wa.me/' . $full . '?text=' . rawurlencode($waMsg);
        }
        $this->logActivity('customer_notified', 'CustomerNotification', (int) $id, "Notificação enviada ao cliente ({$clientName}/{$clientEmail}): {$title}");
        return response()->json([
            'success' => true,
            'message' => 'Notificação enviada para o Portal do Cliente!',
            'notification' => $row,
            'whatsapp_url' => $waUrl,
        ]);
    }

    public function myNotifications(Request $request)
    {
        $this->ensureCustomerNotificationsTable();
        $u = $request->user();
        $email = strtolower((string) $u->email);
        $name = strtolower(trim((string) $u->name));
        $company = strtolower(trim((string) ($u->customer?->company_name ?? '')));
        $items = DB::table('customer_notifications')
            ->where(function ($q) use ($u, $email, $name, $company) {
                $q->where('user_id', $u->id);
                if ($email !== '') $q->orWhereRaw('LOWER(client_email) = ?', [$email]);
                if ($name !== '') $q->orWhereRaw('LOWER(client_name) = ?', [$name]);
                if ($company !== '') $q->orWhereRaw('LOWER(client_name) = ?', [$company]);
            })
            ->orderByDesc('id')
            ->limit(100)
            ->get();
        $unread = $items->filter(fn ($n) => !$n->is_read)->count();
        return response()->json(['success' => true, 'notifications' => $items, 'unread_count' => $unread]);
    }

    public function markNotificationRead(Request $request, $id)
    {
        $this->ensureCustomerNotificationsTable();
        DB::table('customer_notifications')->where('id', (int) $id)->update(['is_read' => true, 'updated_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead(Request $request)
    {
        $this->ensureCustomerNotificationsTable();
        $u = $request->user();
        $email = strtolower((string) $u->email);
        DB::table('customer_notifications')
            ->where('user_id', $u->id)
            ->orWhereRaw('LOWER(client_email) = ?', [$email])
            ->update(['is_read' => true, 'updated_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function myOperations(Request $request)
    {
        $this->ensureOperationsTable();
        $u = $request->user();
        $email = strtolower(trim((string) $u->email));
        $name = strtolower(trim((string) $u->name));
        $company = strtolower(trim((string) ($u->customer?->company_name ?? '')));
        $rows = DB::table('unit_operations')->orderByDesc('id')->limit(300)->get();
        $mine = $rows->filter(function ($r) use ($u, $email, $name, $company) {
            $meta = $r->meta_json ? (json_decode($r->meta_json, true) ?: []) : [];
            $mEmail = strtolower(trim((string) ($meta['client_email'] ?? '')));
            $mUid = isset($meta['user_id']) ? (int) $meta['user_id'] : 0;
            $cName = strtolower(trim((string) ($r->client_name ?? '')));
            if ($mUid > 0 && $mUid === (int) $u->id) return true;
            if ($email !== '' && $mEmail !== '' && $mEmail === $email) return true;
            if ($name !== '' && $cName !== '' && $cName === $name) return true;
            if ($company !== '' && $cName !== '' && $cName === $company) return true;
            return false;
        })->map(function ($r) {
            $r->meta = $r->meta_json ? (json_decode($r->meta_json, true) ?: []) : [];
            return $r;
        })->values();
        return response()->json(['success' => true, 'operations' => $mine]);
    }

    public function myOperationProofDecision(Request $request, $id)
    {
        $this->ensureOperationsTable();
        $u = $request->user();
        $op = DB::table('unit_operations')->where('id', (int) $id)->first();
        abort_unless($op, 404, 'Ordem de produção não encontrada.');
        $meta = $op->meta_json ? (json_decode($op->meta_json, true) ?: []) : [];
        $email = strtolower(trim((string) $u->email));
        $name = strtolower(trim((string) $u->name));
        $company = strtolower(trim((string) ($u->customer?->company_name ?? '')));
        $mEmail = strtolower(trim((string) ($meta['client_email'] ?? '')));
        $mUid = isset($meta['user_id']) ? (int) $meta['user_id'] : 0;
        $cName = strtolower(trim((string) ($op->client_name ?? '')));
        $owns = ($mUid > 0 && $mUid === (int) $u->id)
            || ($email !== '' && $mEmail !== '' && $mEmail === $email)
            || ($name !== '' && $cName !== '' && $cName === $name)
            || ($company !== '' && $cName !== '' && $cName === $company);
        abort_unless($owns, 403, 'Sem permissão para responder a esta ordem.');

        $decision = strtolower(trim((string) $request->input('decision', '')));
        abort_unless(in_array($decision, ['approve', 'revision'], true), 422, 'Decisão inválida.');
        $comment = trim((string) $request->input('comment', ''));
        $newStage = $decision === 'approve' ? 'Aprovado' : 'Pré-Impressão';
        $meta['proof_status'] = $decision === 'approve' ? 'approved' : 'revision_requested';
        $meta['proof_comment'] = $comment !== '' ? $comment : null;
        $meta['proof_decided_at'] = now()->toIso8601String();
        $meta['proof_decided_by'] = $u->name ?: $u->email;

        $notes = (string) ($op->notes ?? '');
        $stamp = '[' . now()->format('d/m H:i') . ' • Cliente] ' . ($decision === 'approve' ? 'Prova Digital APROVADA.' : ('Ajuste solicitado: ' . ($comment ?: 'Rever arte')));
        $notes = trim($notes !== '' ? ($notes . "\n" . $stamp) : $stamp);

        DB::table('unit_operations')->where('id', (int) $id)->update([
            'stage' => $newStage,
            'notes' => $notes,
            'meta_json' => json_encode($meta),
            'updated_at' => now(),
        ]);
        $updated = DB::table('unit_operations')->where('id', (int) $id)->first();
        $updated->meta = $meta;
        $this->logActivity('proof_decision', 'UnitOperation', (int) $id, "Cliente respondeu à Prova Digital ({$decision}) em '{$op->title}'.");
        return response()->json([
            'success' => true,
            'message' => $decision === 'approve' ? 'Prova digital aprovada! A equipa avançou para produção.' : 'Pedido de ajuste registado com sucesso.',
            'operation' => $updated,
        ]);
    }

    private function ensureTalentBankTable(): void
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('talent_bank')) {
            return;
        }
        \Illuminate\Support\Facades\Schema::create('talent_bank', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('email', 255)->nullable();
            $table->string('telefone', 50)->nullable();
            $table->string('especialidade', 255)->nullable();
            $table->string('nivel', 60)->default('Pleno');
            $table->unsignedBigInteger('job_id')->nullable()->index();
            $table->string('stage', 60)->default('Disponível');
            $table->timestamps();
        });
    }

    public function adminTalents()
    {
        $this->admin();
        $this->ensureTalentBankTable();
        $items = DB::table('talent_bank')->orderByDesc('id')->limit(300)->get()->map(function ($t) {
            $t->data = $t->created_at ? date('d/m/Y', strtotime((string) $t->created_at)) : date('d/m/Y');
            return $t;
        });
        return response()->json(['success' => true, 'talents' => $items]);
    }

    public function createAdminTalent(Request $request)
    {
        $this->admin();
        $this->ensureTalentBankTable();
        $nome = trim((string) $request->input('nome', ''));
        abort_if($nome === '', 422, 'O nome do candidato é obrigatório.');
        $jobId = $request->filled('job_id') ? (int) $request->input('job_id') : null;
        $stage = trim((string) $request->input('stage', '')) ?: ($jobId ? 'Inscrito' : 'Disponível');
        $id = DB::table('talent_bank')->insertGetId([
            'nome' => $nome,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'telefone' => trim((string) $request->input('telefone', '')) ?: null,
            'especialidade' => trim((string) $request->input('especialidade', '')) ?: null,
            'nivel' => trim((string) $request->input('nivel', 'Pleno')) ?: 'Pleno',
            'job_id' => $jobId,
            'stage' => $stage,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $row = DB::table('talent_bank')->where('id', $id)->first();
        $row->data = date('d/m/Y');
        $this->logActivity('talent_created', 'TalentBank', (int) $id, "Talento '{$nome}' adicionado ao Banco de Talentos.");
        return response()->json(['success' => true, 'talent' => $row, 'message' => "{$nome} adicionado ao Banco de Talentos!"]);
    }

    public function storePublicTalent(Request $request)
    {
        $this->ensureTalentBankTable();
        $nome = trim((string) $request->input('nome', ''));
        $telefone = trim((string) $request->input('telefone', ''));
        if (mb_strlen($nome) < 2) {
            return response()->json(['success' => false, 'message' => 'Introduza o seu nome completo.'], 422);
        }
        if (mb_strlen($telefone) < 6) {
            return response()->json(['success' => false, 'message' => 'Introduza um número de telefone ou WhatsApp válido.'], 422);
        }
        $id = DB::table('talent_bank')->insertGetId([
            'nome' => $nome,
            'email' => trim((string) $request->input('email', '')) ?: null,
            'telefone' => $telefone,
            'especialidade' => trim((string) $request->input('especialidade', 'Geral')) ?: 'Geral',
            'nivel' => trim((string) $request->input('nivel', 'Pleno')) ?: 'Pleno',
            'job_id' => null,
            'stage' => 'Candidatura Web',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'talent_id' => $id, 'message' => 'Candidatura registada no Banco de Talentos RACHI!']);
    }

    public function updateAdminTalent(Request $request, $id)
    {
        $this->admin();
        $this->ensureTalentBankTable();
        $existing = DB::table('talent_bank')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Talento não encontrado.');
        DB::table('talent_bank')->where('id', (int) $id)->update([
            'nome' => trim((string) $request->input('nome', $existing->nome)) ?: $existing->nome,
            'email' => $request->has('email') ? (trim((string) $request->input('email')) ?: null) : $existing->email,
            'telefone' => $request->has('telefone') ? (trim((string) $request->input('telefone')) ?: null) : $existing->telefone,
            'especialidade' => $request->has('especialidade') ? (trim((string) $request->input('especialidade')) ?: null) : $existing->especialidade,
            'nivel' => trim((string) $request->input('nivel', $existing->nivel)) ?: $existing->nivel,
            'job_id' => $request->has('job_id') ? ($request->filled('job_id') ? (int) $request->input('job_id') : null) : $existing->job_id,
            'stage' => trim((string) $request->input('stage', $existing->stage)) ?: $existing->stage,
            'updated_at' => now(),
        ]);
        $row = DB::table('talent_bank')->where('id', (int) $id)->first();
        $row->data = $row->created_at ? date('d/m/Y', strtotime((string) $row->created_at)) : date('d/m/Y');
        return response()->json(['success' => true, 'talent' => $row]);
    }

    public function deleteAdminTalent($id)
    {
        $this->admin();
        $this->ensureTalentBankTable();
        $existing = DB::table('talent_bank')->where('id', (int) $id)->first();
        abort_unless($existing, 404, 'Talento não encontrado.');
        DB::table('talent_bank')->where('id', (int) $id)->delete();
        $this->logActivity('talent_deleted', 'TalentBank', (int) $id, "Talento '{$existing->nome}' removido do Banco de Talentos.");
        return response()->json(['success' => true, 'message' => 'Talento removido do Banco de Talentos.']);
    }

    private function ensureLiveChatTables(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('live_chat_sessions')) {
            \Illuminate\Support\Facades\Schema::create('live_chat_sessions', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('id', 100)->primary();
                $table->string('visitor_name', 255)->default('Visitante do Site');
                $table->string('company', 255)->default('Website Oficial RACHI');
                $table->string('channel', 40)->default('livechat');
                $table->string('phone', 50)->nullable();
                $table->string('ai_mode', 40)->default('ai_handling');
                $table->string('handoff_reason', 255)->nullable();
                $table->string('status', 40)->default('online');
                $table->integer('unread_count')->default(0);
                $table->string('subject', 255)->default('Atendimento em Tempo Real');
                $table->string('last_time', 20)->nullable();
                $table->timestamps();
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasTable('live_chat_messages')) {
            \Illuminate\Support\Facades\Schema::create('live_chat_messages', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('session_id', 100)->index();
                $table->string('sender', 30)->default('customer');
                $table->text('text');
                $table->string('time_label', 20)->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function adminLiveChatConversations()
    {
        $this->admin();
        $this->ensureLiveChatTables();
        $sessions = DB::table('live_chat_sessions')->orderByDesc('updated_at')->limit(100)->get();
        $ids = $sessions->pluck('id')->all();
        $msgsBySession = $ids
            ? DB::table('live_chat_messages')->whereIn('session_id', $ids)->orderBy('id')->get()->groupBy('session_id')
            : collect();
        $conversations = $sessions->map(function ($s) use ($msgsBySession) {
            $msgs = ($msgsBySession->get($s->id) ?? collect())->map(fn ($m) => [
                'id' => $m->id,
                'sender' => $m->sender,
                'text' => $m->text,
                'time' => $m->time_label ?: date('H:i', strtotime((string) ($m->created_at ?? 'now'))),
            ])->values();
            return [
                'id' => $s->id,
                'sessionId' => $s->id,
                'name' => $s->visitor_name,
                'company' => $s->company,
                'channel' => $s->channel,
                'aiMode' => $s->ai_mode,
                'handoffReason' => $s->handoff_reason,
                'phone' => $s->phone ?: '+244 972 888 585',
                'avatar' => strtoupper(mb_substr($s->visitor_name ?: 'VS', 0, 2)),
                'avatarBg' => $s->channel === 'whatsapp' ? 'bg-emerald-600' : ($s->channel === 'portal' ? 'bg-amber-600' : 'bg-[#0050f0]'),
                'status' => $s->status,
                'unread' => (int) $s->unread_count,
                'lastTime' => $s->last_time ?: date('H:i'),
                'subject' => $s->subject,
                'messages' => $msgs,
            ];
        })->values();
        return response()->json(['success' => true, 'conversations' => $conversations]);
    }

    public function adminLiveChatReply(Request $request, $sessionId)
    {
        $this->admin();
        $this->ensureLiveChatTables();
        $text = trim((string) $request->input('text', ''));
        abort_if($text === '', 422, 'A mensagem é obrigatória.');
        $time = date('H:i');
        DB::table('live_chat_sessions')->updateOrInsert(
            ['id' => (string) $sessionId],
            ['ai_mode' => 'human_handling', 'unread_count' => 0, 'last_time' => $time, 'updated_at' => now()]
        );
        DB::table('live_chat_messages')->insert([
            'session_id' => (string) $sessionId,
            'sender' => 'agent',
            'text' => $text,
            'time_label' => $time,
            'created_at' => now(),
        ]);
        return response()->json(['success' => true, 'time' => $time]);
    }

    public function adminLiveChatMode(Request $request, $sessionId)
    {
        $this->admin();
        $this->ensureLiveChatTables();
        $mode = trim((string) $request->input('ai_mode', 'human_handling'));
        $status = trim((string) $request->input('status', 'online'));
        $note = trim((string) $request->input('system_text', ''));
        $time = date('H:i');
        DB::table('live_chat_sessions')->where('id', (string) $sessionId)->update([
            'ai_mode' => $mode,
            'status' => $status,
            'unread_count' => 0,
            'last_time' => $time,
            'updated_at' => now(),
        ]);
        if ($note !== '') {
            DB::table('live_chat_messages')->insert([
                'session_id' => (string) $sessionId,
                'sender' => 'system',
                'text' => $note,
                'time_label' => $time,
                'created_at' => now(),
            ]);
        }
        return response()->json(['success' => true]);
    }

    public function adminLiveChatDelete(Request $request, $sessionId)
    {
        $this->admin();
        $this->ensureLiveChatTables();
        $sid = substr((string) $sessionId, 0, 100);
        DB::table('live_chat_messages')->where('session_id', $sid)->delete();
        DB::table('live_chat_sessions')->where('id', $sid)->delete();
        return response()->json(['success' => true, 'message' => 'Conversa eliminada com sucesso.']);
    }

    public function updateCapitalJob(Request $request, $id)
    {
        $this->admin();
        $service = Service::findOrFail($id);
        $cargo = trim((string) $request->input('cargo', $service->name));
        abort_if($cargo === '', 422, 'O título do cargo/vaga é obrigatório.');
        $empresa = trim((string) $request->input('empresa', 'RACHI Human Capital')) ?: 'RACHI Human Capital';
        $local = trim((string) $request->input('local', 'Luanda')) ?: 'Luanda';
        $mod = trim((string) $request->input('mod', 'Presencial')) ?: 'Presencial';
        $sal = trim((string) $request->input('sal', 'Sob Proposta')) ?: 'Sob Proposta';
        $req = trim((string) $request->input('req', $service->short_description ?? '')) ?: 'Consultoria & Alocação Especializada';
        $prazo = trim((string) $request->input('prazo', '30 dias')) ?: '30 dias';
        $statusStr = strtolower((string) $request->input('status', 'active'));
        $dbStatus = in_array($statusStr, ['encerrada', 'inactive', 'inativo'], true) ? 'inactive' : 'active';
        $numPrice = preg_replace('/[^0-9.]/', '', str_replace(',', '.', $sal));
        $estDays = (int) preg_replace('/[^0-9]/', '', $prazo) ?: ($service->estimated_days ?? 30);

        $service->update([
            'name' => $cargo,
            'short_description' => $req,
            'base_price' => is_numeric($numPrice) && (float) $numPrice > 0 ? (float) $numPrice : $service->base_price,
            'estimated_days' => $estDays,
            'status' => $dbStatus,
        ]);
        $this->logActivity('job_updated', Service::class, $service->id, "Vaga '{$cargo}' atualizada no Human Capital.");

        return response()->json([
            'success' => true,
            'message' => "Vaga '{$cargo}' atualizada com sucesso!",
            'job' => [
                'id' => $service->id,
                'cargo' => $cargo,
                'empresa' => $empresa,
                'local' => $local,
                'mod' => $mod,
                'modelo' => $mod,
                'sal' => $sal,
                'prazo' => $prazo,
                'req' => $req,
                'status' => $dbStatus === 'active' ? 'Aberta' : 'Encerrada',
            ],
        ]);
    }

    public function deleteCapitalJob($id)
    {
        $this->admin();
        $service = Service::findOrFail($id);
        $name = $service->name;
        $service->delete();
        $this->logActivity('job_deleted', Service::class, (int) $id, "Vaga '{$name}' removida do Human Capital.");
        return response()->json(['success' => true, 'message' => "Vaga '{$name}' removida com sucesso!"]);
    }

    public function adminTecProducts()
    {
        $this->admin();
        $products = Product::with(['category', 'primaryImage'])
            ->latest('id')
            ->get()
            ->map(function ($p) {
                $arr = $p->toArray();
                $arr['category_name'] = $p->category?->name;
                $arr['image'] = $p->primaryImage?->path;
                return $arr;
            });
        return response()->json(['success' => true, 'products' => $products]);
    }

    public function updateTecProduct(Request $request, $id)
    {
        $this->admin();
        $product = Product::findOrFail($id);
        $product->fill(array_filter([
            'name' => $request->input('name', $request->input('nome')),
            'sku' => $request->input('sku'),
            'price' => $request->input('price', $request->input('preco_raw')),
            'stock_quantity' => $request->input('stock_quantity', $request->input('est')),
            'minimum_stock' => $request->input('minimum_stock', $request->input('min_est')),
            'status' => $request->input('status'),
        ], fn ($v) => $v !== null));
        $product->save();
        return response()->json(['success' => true, 'product' => $product]);
    }

    public function deleteTecProduct($id)
    {
        $this->admin();
        Product::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function adminCourses()
    {
        $this->admin();
        return response()->json(['success' => true, 'courses' => Course::latest('id')->get()]);
    }

    public function updateAdminCourse(Request $request, $id)
    {
        $this->admin();
        $course = Course::findOrFail($id);
        $course->fill(array_filter([
            'name' => $request->input('name', $request->input('titulo')),
            'price' => $request->input('price', $request->input('preco_raw')),
            'duration_hours' => $request->input('duration_hours', $request->input('carga')),
            'status' => $request->input('status'),
        ], fn ($v) => $v !== null));
        $course->save();
        return response()->json(['success' => true, 'course' => $course]);
    }

    public function deleteAdminCourse($id)
    {
        $this->admin();
        Course::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function adminPrintProducts()
    {
        $this->admin();
        $unit = BusinessUnit::where('slug', 'print')->first();
        $products = $unit ? Product::where('business_unit_id', $unit->id)->latest('id')->get() : collect();
        $items = $unit ? Service::where('business_unit_id', $unit->id)->latest('id')->get() : collect();
        return response()->json(['success' => true, 'products' => $products, 'items' => $items]);
    }

    public function syncPrintCatalog()
    {
        $this->admin();
        $buId = (int) (BusinessUnit::where('slug', 'print')->value('id') ?? 2);
        $printServices = \App\Http\Controllers\Public\BusinessUnitController::getRawPrintServices();
        $added = 0;
        foreach ($printServices as $line) {
            $baseDigits = preg_replace('/[^\d.,]/', '', (string) ($line['starting_price'] ?? '25000'));
            $basePrice = (float) str_replace(',', '.', str_replace('.', '', $baseDigits)) ?: 25000;
            foreach (($line['products'] ?? []) as $prod) {
                $name = trim((string) ($prod['name'] ?? ''));
                if ($name === '') continue;
                $slug = 'print-prod-' . \Illuminate\Support\Str::slug($name);
                if (in_array($slug, ['print-prod-decoracao-de-frotas-outdoors-mupis', 'print-prod-decoracao-frotas'], true)) continue;
                $exists = Service::withTrashed()
                    ->where('slug', $slug)
                    ->orWhere(function ($q) use ($buId, $name) {
                        $q->where('business_unit_id', $buId)
                          ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name)]);
                    })
                    ->exists();
                if ($exists) continue;
                $specs = is_array($prod['specs'] ?? null) ? implode(' | ', $prod['specs']) : ($prod['tag'] ?? 'Acabamento Premium');
                Service::create([
                    'business_unit_id' => $buId,
                    'name' => $name,
                    'slug' => $slug,
                    'short_description' => mb_substr($specs, 0, 250),
                    'description' => $prod['desc'] ?? $specs,
                    'base_price' => $basePrice,
                    'estimated_days' => 3,
                    'status' => 'active',
                ]);
                $added++;
            }
        }
        $this->logActivity('print_catalog_synced', Service::class, null, "Catálogo gráfico sincronizado ({$added} produtos adicionados).");
        return response()->json([
            'success' => true,
            'added' => $added,
            'message' => $added > 0 ? "{$added} produtos gráficos sincronizados com sucesso!" : 'Todos os produtos gráficos já estão sincronizados.',
            'items' => Service::where('business_unit_id', $buId)->latest('id')->get(),
        ]);
    }

    public function updatePrintService(Request $request, $id)
    {
        $this->admin();
        $product = Product::find($id);
        if ($product) {
            $product->fill(array_filter([
                'name' => $request->input('name', $request->input('nome')),
                'price' => $request->input('price', $request->input('preco_raw')),
                'status' => $request->input('status'),
            ], fn ($v) => $v !== null));
            $product->save();
            return response()->json(['success' => true, 'product' => $product]);
        }
        $service = Service::findOrFail($id);
        $service->fill(array_filter([
            'name' => $request->input('name', $request->input('nome')),
            'base_price' => $request->input('base_price', $request->input('preco_raw')),
            'status' => $request->input('status'),
        ], fn ($v) => $v !== null));
        $service->save();
        return response()->json(['success' => true, 'service' => $service]);
    }

    public function deletePrintService($id)
    {
        $this->admin();
        $product = Product::find($id);
        if ($product) {
            $product->delete();
        } else {
            Service::findOrFail($id)->delete();
        }
        return response()->json(['success' => true]);
    }
}

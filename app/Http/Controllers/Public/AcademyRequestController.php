<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\{BusinessUnit, Course, Customer, Role, ServiceRequest, ServiceRequestStatusHistory, User};
use Illuminate\Http\{JsonResponse, RedirectResponse, Request};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AcademyRequestController extends Controller
{
    public function store(Request $request)
    {
        $raw = json_decode($request->getContent(), true);
        if (is_array($raw)) {
            $request->merge($raw);
        }

        $nome = trim($request->input('name', $request->input('nome', $request->input('solicitanteNome', ''))));
        $telefone = trim($request->input('phone', $request->input('telefone', $request->input('solicitanteTelefone', ''))));
        $email = trim($request->input('email', $request->input('solicitanteEmail', '')));
        $empresa = trim($request->input('empresa', $request->input('company', $request->input('solicitanteEmpresa', ''))));
        $modalidade = trim($request->input('modalidade', $request->input('modalidadeSelecionada', $request->input('curso', ''))));
        $detalhes = trim($request->input('message', $request->input('mensagem', $request->input('detalhes', $request->input('solicitanteMensagem', '')))));

        if (empty($nome)) {
            throw ValidationException::withMessages(['name' => 'Por favor, indique o seu nome completo.']);
        }

        $phoneDigits = preg_replace('/\D/', '', $telefone);
        if (strlen($phoneDigits) < 6 || strlen($phoneDigits) > 15) {
            throw ValidationException::withMessages(['phone' => 'Indique um contacto telefónico válido.']);
        }

        $result = DB::transaction(function () use ($nome, $telefone, $email, $empresa, $modalidade, $detalhes, $phoneDigits) {
            $unit = BusinessUnit::where('slug', 'academy')->firstOrFail();

            $address = !empty($email) ? strtolower($email) : 'acad-' . substr(hash('sha256', $phoneDigits), 0, 20) . '@aluno.rachi.ao';
            $user = User::firstOrCreate(['email' => $address], [
                'name' => $nome,
                'phone' => $telefone,
                'password' => bcrypt(Str::random(32)),
                'role_id' => Role::where('slug', 'customer')->first()?->id ?? 6,
                'status' => 'active',
            ]);

            $customer = Customer::firstOrCreate(['user_id' => $user->id], [
                'type' => !empty($empresa) ? 'company' : 'individual',
                'company_name' => !empty($empresa) ? $empresa : null,
                'trade_name' => !empty($empresa) ? $empresa : $nome,
                'phone' => $telefone,
                'whatsapp' => $telefone,
                'status' => 'active',
            ]);

            if (!empty($empresa) && empty($customer->company_name)) {
                $customer->update(['company_name' => $empresa, 'type' => 'company']);
            }

            $title = !empty($modalidade) ? 'Inscrição Academy: ' . $modalidade : 'Inscrição em Formação Profissional';

            $description = collect([
                '🎓 Unidade: RACHI Academy',
                '📚 Formação / Modalidade: ' . ($modalidade ?: 'Engenharia Social Institucional'),
                '👤 Solicitante / Aluno: ' . $nome,
                !empty($empresa) ? '🏢 Instituição / Empresa: ' . $empresa : null,
                '📞 Contacto: ' . $telefone,
                !empty($email) ? '✉️ Email: ' . $email : null,
                !empty($detalhes) ? "\n📝 Observações / Participantes:\n" . $detalhes : null,
            ])->filter()->implode("\n");

            $record = ServiceRequest::create([
                'protocol' => 'TMP-' . Str::uuid(),
                'customer_id' => $customer->id,
                'business_unit_id' => $unit->id,
                'service_id' => null,
                'title' => Str::limit($title, 255, ''),
                'description' => $description,
                'status' => 'new',
                'priority' => 'normal',
                'requested_date' => now()->toDateString(),
            ]);

            $protocol = sprintf('ACAD-%s-%06d', now()->year, $record->id);
            $record->update(['protocol' => $protocol]);

            ServiceRequestStatusHistory::create([
                'service_request_id' => $record->id,
                'user_id' => $user->id,
                'old_status' => null,
                'new_status' => 'new',
                'comment' => 'Inscrição submetida na página RACHI Academy (' . $title . ')',
                'created_at' => now(),
            ]);

            return [
                'success' => true,
                'protocol' => $protocol,
                'request_id' => $record->id,
                'message' => "Inscrição registada com sucesso na RACHI Academy! Protocolo: {$protocol}.",
            ];
        });

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($result);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}

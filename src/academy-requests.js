export async function receiveAcademyEnrollment(c, helpers) {
  const { body, text, limit, randomToken, fail } = helpers;
  const input = await body(c);
  const data = {
    nome: text(input, 'solicitanteNome', 255, false) || text(input, 'nome', 255, false) || text(input, 'name', 255),
    telefone: text(input, 'solicitanteTelefone', 40, false) || text(input, 'telefone', 40, false) || text(input, 'phone', 40),
    email: (input.solicitanteEmail || input.email || '').trim().toLowerCase(),
    empresa: text(input, 'solicitanteEmpresa', 255, false) || text(input, 'empresa', 255, false),
    modalidade: text(input, 'modalidadeSelecionada', 255, false) || text(input, 'modalidade', 255, false) || 'Engenharia Social Institucional',
    mensagem: text(input, 'solicitanteMensagem', 3000, false) || text(input, 'mensagem', 3000, false),
  };
  const digits = data.telefone.replace(/\D/g, '');
  if (digits.length < 6 || digits.length > 15) return fail(422, 'Indique um contacto telefónico válido.');
  await limit(c, 'academy-enrollment', 20);
  const db = c.get('db');
  const result = await db.transaction(async () => {
    const unit = await db.one("SELECT id FROM business_units WHERE slug='academy'");
    if (!unit) return fail(503, 'RACHI Academy indisponível.');
    const address = data.email || `acad-${digits.slice(-8)}@aluno.rachi.ao`;
    let account = await db.one('SELECT id FROM users WHERE lower(email)=$1 AND deleted_at IS NULL', [address]);
    if (!account) {
      const role = await db.one("SELECT id FROM roles WHERE slug='customer'");
      if (!role) return fail(503, 'Registo de clientes indisponível.');
      account = await db.one(`INSERT INTO users(name,email,phone,password,role_id,status,created_at,updated_at)
        VALUES($1,$2,$3,extensions.crypt($4,extensions.gen_salt('bf',12)),$5,'active',now(),now()) RETURNING id`,
        [data.nome, address, data.telefone, randomToken(), role.id]);
    }
    let customer = await db.one('SELECT id FROM customers WHERE user_id=$1 AND deleted_at IS NULL', [account.id]);
    if (!customer) {
      customer = await db.one(`INSERT INTO customers(user_id,type,company_name,trade_name,phone,whatsapp,status,created_at,updated_at)
        VALUES($1,$2,$3,$4,$5,$5,'active',now(),now()) RETURNING id`,
        [account.id, data.empresa ? 'company' : 'individual', data.empresa || null, data.empresa || data.nome, data.telefone]);
    }
    const sequence = await db.one("SELECT nextval(pg_get_serial_sequence('service_requests','id')) id");
    const protocol = `ACAD-${new Date().getUTCFullYear()}-${String(sequence.id).padStart(6, '0')}`;
    const description = [
      `🎓 Formação: ${data.modalidade}`,
      `👤 Aluno / Solicitante: ${data.nome}`,
      data.empresa && `🏢 Empresa / Instituição: ${data.empresa}`,
      `📞 Telefone / WhatsApp: ${data.telefone}`,
      data.email && `✉️ Email: ${data.email}`,
      data.mensagem && `📝 Observações / Participantes:\n${data.mensagem}`,
    ].filter(Boolean).join('\n');
    await db.query(`INSERT INTO service_requests(id,protocol,customer_id,business_unit_id,service_id,title,description,priority,status,requested_date,created_at,updated_at)
      VALUES($1,$2,$3,$4,NULL,$5,$6,'normal','new',CURRENT_DATE,now(),now())`,
      [sequence.id, protocol, customer.id, unit.id, ('Inscrição Academy: ' + data.modalidade).slice(0, 255), description]);
    await db.query(`INSERT INTO service_request_status_histories(service_request_id,user_id,old_status,new_status,comment,created_at)
      VALUES($1,$2,NULL,'new',$3,now())`, [sequence.id, account.id, `Inscrição submetida na página RACHI Academy (${data.modalidade})`]);
    return { protocol, request_id: sequence.id };
  });
  return c.json({
    success: true,
    protocol: result.protocol,
    request_id: result.request_id,
    message: `Inscrição registada com sucesso na RACHI Academy! Protocolo: ${result.protocol}.`
  });
}

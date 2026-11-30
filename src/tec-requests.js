export async function receiveTecRequest(c, helpers) {
  const { body, text, limit, randomToken, fail } = helpers;
  const input = await body(c);
  const data = {
    nome: text(input, 'nome', 255, false) || text(input, 'name', 255),
    telefone: text(input, 'telefone', 40, false) || text(input, 'phone', 40),
    email: (input.email || '').trim().toLowerCase(),
    empresa: text(input, 'empresa', 255, false) || text(input, 'company', 255, false),
    servico: text(input, 'servico', 255, false) || text(input, 'assunto', 255, false) || 'Tecnologia & Consultoria',
    service_slug: text(input, 'service_slug', 100, false),
    plano: text(input, 'plano', 255, false) || text(input, 'plano_selecionado', 255, false),
    detalhes: text(input, 'detalhes', 3000, false) || text(input, 'mensagem', 3000, false) || text(input, 'message', 3000, false),
  };
  const digits = data.telefone.replace(/\D/g, '');
  if (digits.length < 6 || digits.length > 15) return fail(422, 'Indique um contacto telefónico válido.');
  await limit(c, 'tec-request', 20);
  const db = c.get('db');
  const result = await db.transaction(async () => {
    const unit = await db.one("SELECT id FROM business_units WHERE slug='tec'");
    if (!unit) return fail(503, 'RACHI Tec indisponível.');
    const address = data.email || `tec-${digits.slice(-8)}@contact.rachi.ao`;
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
    const protocol = `TEC-${new Date().getUTCFullYear()}-${String(sequence.id).padStart(6, '0')}`;
    const description = [
      `🖥️ Serviço: ${data.servico}`,
      `👤 Solicitante: ${data.nome}`,
      data.empresa && `🏢 Empresa: ${data.empresa}`,
      `📞 Telefone / WhatsApp: ${data.telefone}`,
      data.email && `✉️ Email: ${data.email}`,
      data.plano && `⭐ Plano: ${data.plano}`,
      data.detalhes && `📝 Detalhes da Demanda:\n${data.detalhes}`,
    ].filter(Boolean).join('\n');
    await db.query(`INSERT INTO service_requests(id,protocol,customer_id,business_unit_id,service_id,title,description,priority,status,requested_date,created_at,updated_at)
      VALUES($1,$2,$3,$4,NULL,$5,$6,'normal','new',CURRENT_DATE,now(),now())`,
      [sequence.id, protocol, customer.id, unit.id, ('RACHI Tec: ' + data.servico).slice(0, 255), description]);
    await db.query(`INSERT INTO service_request_status_histories(service_request_id,user_id,old_status,new_status,comment,created_at)
      VALUES($1,$2,NULL,'new',$3,now())`, [sequence.id, account.id, `Proposta solicitada na página RACHI Tec (${data.servico})`]);
    return { protocol, request_id: sequence.id };
  });
  return c.json({
    success: true,
    protocol: result.protocol,
    request_id: result.request_id,
    message: `Solicitação registada com sucesso! Protocolo: ${result.protocol}.`
  });
}

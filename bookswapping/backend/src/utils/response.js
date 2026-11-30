/**
 * Format respons seragam (lihat DDS Bab VII):
 *  sukses -> { success: true, message?, data, meta? }
 *  galat  -> { success: false, message, errors?, code? }
 */
export function ok(res, data = null, { status = 200, message, meta } = {}) {
  const body = { success: true };
  if (message) body.message = message;
  body.data = data;
  if (meta) body.meta = meta;
  return res.status(status).json(body);
}

export const created = (res, data = null, opts = {}) => ok(res, data, { ...opts, status: 201 });

export function failBody(message, { errors, code } = {}) {
  const body = { success: false, message };
  if (errors) body.errors = errors;
  if (code) body.code = code;
  return body;
}

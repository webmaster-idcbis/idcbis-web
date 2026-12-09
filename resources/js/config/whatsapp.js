/**
 * Canal de WhatsApp del sitio público.
 * El número es de prueba: no corresponde a una línea real.
 * Reemplazarlo por el número institucional antes de publicar.
 */
export const WHATSAPP_TEST_PHONE = '573000000000'

export function whatsAppChatUrl(message = '') {
  const phone = String(WHATSAPP_TEST_PHONE).replace(/\D/g, '')
  const text = encodeURIComponent(message)
  return `https://wa.me/${phone}?text=${text}`
}

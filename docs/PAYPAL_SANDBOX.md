# Pasarela de pago: PayPal en modo de pruebas (sandbox)

## Qué se implementó

- Tercera forma de pago en `/comprar`: **PayPal (modo de pruebas)**.
- Solo aparece si en `config/config.php` del servidor existe `PAYPAL_CLIENT_ID`.
  Sin esa constante, la tienda funciona igual que antes (transferencia y contra entrega).
- Se usa el SDK JavaScript de PayPal (botones inteligentes) con moneda MXN.
- El monto es el total del carrito calculado por el servidor.

## Flujo

1. El cliente llena sus datos y elige "PayPal (modo de pruebas)".
2. Aparecen los botones de PayPal; antes de abrirse, el navegador valida que el formulario esté completo.
3. El cliente aprueba el pago con una cuenta compradora de prueba (sandbox).
4. Al capturarse el pago, el formulario se envía con la referencia de la transacción (`paypal_order_id`).
5. El servidor registra el pedido en una transacción de base de datos, guarda `forma_pago = paypal` y `referencia_pago`, y descuenta el inventario.

## Configuración

1. Crear una app sandbox en https://developer.paypal.com (Apps & Credentials, modo Sandbox) y copiar su Client ID.
2. Ejecutar `database/paypal_sandbox.sql` una vez en phpMyAdmin.
3. Agregar en el `config.php` del servidor: `const PAYPAL_CLIENT_ID = '...';`
4. Probar con la cuenta compradora de prueba de la sección Sandbox accounts.

## Limitación y mejora para producción

En esta versión el pago se captura desde el navegador y el servidor guarda la referencia sin
consultarla a PayPal. Es suficiente para una demostración con dinero de prueba.
Para cobros reales se debe verificar la transacción desde el servidor con la API REST de PayPal
(Client Secret guardado en `config.php`, nunca en el repositorio) antes de registrar el pedido,
y cambiar el Client ID de sandbox por el de producción.

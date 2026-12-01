-- PayPal (sandbox): agrega la forma de pago y la referencia de la transacción.
-- Ejecutar UNA sola vez en phpMyAdmin (tu base > pestaña SQL), antes de activar PAYPAL_CLIENT_ID.
ALTER TABLE pedidos MODIFY forma_pago ENUM('transferencia','contra_entrega','paypal') NOT NULL;
ALTER TABLE pedidos ADD COLUMN referencia_pago VARCHAR(64) NULL AFTER forma_pago;

# Inglés para la vida

Curso de inglés A1 (15 unidades) con cuentas, pago único y acceso de 4 meses. PHP 8 + MySQL, sin dependencias.

## Instalación en Hostinger (una sola vez)
1. Crear una base de datos MySQL y su usuario desde hPanel.
2. En el servidor, copiar `config.sample.php` como `config.php` y completar: datos de la base, `app_key` (texto aleatorio de 40+ caracteres), `setup_key` (clave temporal) y `base_url`. **`config.php` no se sube a GitHub.**
3. Abrir `https://TU-DOMINIO/setup.php`, poner la clave de instalación y crear el administrador. Después la página se desactiva sola.
4. Entrar a `/admin/` → *Ajustes y pagos* y cargar PayPal y Mercado Pago (las claves se guardan cifradas).

## Cómo funciona
- Compra: `/buy.php` crea la cuenta y lleva a PayPal o Mercado Pago. El precio sale siempre del servidor y cada pago se verifica con la API del proveedor.
- Acceso: cada pago suma N meses (por defecto 4). Si renueva antes de vencer, se suman a la fecha vigente.
- Suspensión: al vencer, `/app/` muestra la pantalla de renovación; el progreso queda guardado y se recupera al renovar.
- A2: se activa desde el admin (enlace de compra y código de descuento).
- Progreso: se sincroniza con el servidor (`/api/progress.php`) y también queda en el dispositivo.

## Actualizar el curso
Reemplazar `private/app.html` por la nueva versión del archivo HTML y hacer commit.

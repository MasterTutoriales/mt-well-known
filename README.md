# MT Well-Known

[![Licencia: GPL v3 o posterior](https://img.shields.io/github/license/MasterTutoriales/mt-well-known)](LICENSE)
[![WordPress 6.0+, probado hasta 7.1](https://img.shields.io/badge/WordPress-6.0%2B%20%C2%B7%20probado%207.1-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/download/)
[![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/supported-versions.php)
[![Quality Gate (SonarQube Cloud)](https://sonarcloud.io/api/project_badges/measure?project=MasterTutoriales_mt-well-known&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=MasterTutoriales_mt-well-known)
[![Seguridad (SonarQube Cloud)](https://sonarcloud.io/api/project_badges/measure?project=MasterTutoriales_mt-well-known&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=MasterTutoriales_mt-well-known)
[![Fiabilidad (SonarQube Cloud)](https://sonarcloud.io/api/project_badges/measure?project=MasterTutoriales_mt-well-known&metric=reliability_rating)](https://sonarcloud.io/summary/new_code?id=MasterTutoriales_mt-well-known)
[![Mantenibilidad (SonarQube Cloud)](https://sonarcloud.io/api/project_badges/measure?project=MasterTutoriales_mt-well-known&metric=sqale_rating)](https://sonarcloud.io/summary/new_code?id=MasterTutoriales_mt-well-known)
[![Semgrep: análisis en cada commit](https://img.shields.io/badge/Semgrep-an%C3%A1lisis%20en%20cada%20commit-2D9C6F?logo=semgrep&logoColor=white)](https://semgrep.dev/)
[![Último cambio](https://img.shields.io/github/last-commit/MasterTutoriales/mt-well-known)](https://github.com/MasterTutoriales/mt-well-known/commits/main)

Plugin de WordPress de [MasterTutoriales](https://mastertutoriales.com). Versión **1.1.1**.

Sirve desde WordPress los archivos «well-known» y `.txt` que buscan navegadores, buscadores, gestores de contraseñas y otros servicios. Cada archivo tiene su propio interruptor y su propio contenido, y **todo está desactivado de serie**.

Ajustes: **Ajustes › MT Well-Known**.

## Archivos

| Grupo | Archivos |
|---|---|
| Seguridad | `/.well-known/security.txt` (RFC 9116, también firmado con PGP; `/security.txt` redirige), `/.well-known/change-password` |
| Buscadores e IA | `/robots.txt` (con la línea `Content-Signal`), `/llms.txt`, `/ai.txt`, `/.well-known/tdmrep.json` (W3C TDMRep, con cabeceras HTTP opcionales) |
| Privacidad | `/.well-known/gpc.json` (Global Privacy Control) |
| Identidad | `/.well-known/atproto-did` (Bluesky), `/.well-known/nostr.json` (NIP-05), `/.well-known/discord`, `/.well-known/did.json`, `/pgp-key.txt` |
| Apps y pagos | `assetlinks.json`, `apple-app-site-association`, verificación de Apple Pay |
| Publicidad | `/ads.txt`, `/app-ads.txt`, `/sellers.json`, `/.well-known/pubvendors.json` |
| Información del sitio | `/humans.txt` (añade `<link rel="author">`), `/carbon.txt` (también en `/.well-known/carbon.txt`) |
| Rendimiento | `/.well-known/traffic-advice` (proxy de precarga privada de Chrome) |

Además, hasta 30 **archivos propios** en `/.well-known/…` o como `.txt` y `.json` en la raíz. Las rutas de validación de certificados (`acme-challenge`, `pki-validation`) están reservadas.

## Protecciones

- Un archivo solo se publica si su contenido es válido: JSON correcto, `security.txt` con `Contact` y un `Expires` futuro, DID, claves de Nostr y línea de Discord con el formato correcto.
- Las plantillas contienen la palabra `EJEMPLO` y no se publican hasta que las completas.
- Un contenido que parece una clave privada se rechaza siempre y no se guarda.
- Si otro plugin (Ads.txt Manager, MT Anuncios, Security.txt Manager, Rank Math) o un archivo real del servidor ya sirven la misma dirección, el plugin no la toca y explica por qué.
- Aviso en el escritorio 30 días antes de que caduque `Expires` de `security.txt`.
- Cada respuesta lleva su `Content-Type`, `X-Content-Type-Options: nosniff`, `X-Robots-Tag: noindex` y una `Content-Security-Policy` con `sandbox`: ningún archivo puede ejecutar scripts en el navegador. `Access-Control-Allow-Origin: *` solo donde el estándar lo pide (nostr.json, atproto-did, did.json).
- No se conecta a ningún servicio externo.

## Revisión de seguridad

El código ha pasado las revisiones de seguridad y calidad (noviembre de 2026):

- [Plugin Check](https://wordpress.org/plugins/plugin-check/), la herramienta oficial del equipo de plugins de WordPress.org: sin errores salvo el aviso de `Update URI`, que es intencionado (impide que un plugin de WordPress.org con el mismo nombre sustituya a este).
- [JAZ-X Code Inspection](https://wordpress.org/plugins/jaz-x-code-inspection/), inspección estática del código: «Low concern», 0 señales.
- [Semgrep](https://semgrep.dev/), análisis estático de seguridad: 0 problemas.

Si encuentras un problema de seguridad, lee [SECURITY.md](SECURITY.md).

## Verificar las descargas

Cada versión publicada en [Releases](https://github.com/MasterTutoriales/mt-well-known/releases) incluye el .zip del plugin, su firma PGP (`.zip.asc`) y las sumas de control SHA-256 y SHA-512 firmadas (`SHA256SUMS.asc`, `SHA512SUMS.asc`).

- Clave pública: [KEYS.asc](KEYS.asc) (MasterTutoriales Releases)
- Huella: `1CDD 5512 3BB2 AF6F DF5D  EF40 984A FB5D 5915 8993`
- La clave está firmada por la clave de Proton Mail de nuestro contacto de seguridad, el que indica [security.txt](https://mastertutoriales.com/.well-known/security.txt) (huella `18A5 D207 B567 3C8A D62A  1C71 4AB6 6E03 4FF2 A653`). Si tienes esa clave, `gpg --check-signatures 1CDD55123BB2AF6FDF5DEF40984AFB5D59158993` muestra su firma como `sig!`.

```bash
# 1. Importa la clave y comprueba que la huella es exactamente la de arriba
gpg --import KEYS.asc
gpg --fingerprint 1CDD55123BB2AF6FDF5DEF40984AFB5D59158993

# 2. Comprueba la firma del .zip
gpg --verify mt-well-known-1.1.1.zip.asc mt-well-known-1.1.1.zip

# 3. Comprueba las sumas de control (gpg verifica la firma y extrae la lista)
gpg --output SHA256SUMS --decrypt SHA256SUMS.asc
shasum -a 256 -c SHA256SUMS
gpg --output SHA512SUMS --decrypt SHA512SUMS.asc
shasum -a 512 -c SHA512SUMS
```

GnuPG debe mostrar **«Good signature from "MasterTutoriales Releases"»** («Firma correcta» si lo usas en español) y `shasum` debe responder **OK**. El aviso de que la clave no está certificada con una firma de confianza es normal: lo importante es que la huella coincida. Si la firma no es válida o la huella es distinta, no instales el archivo y avísanos (ver [SECURITY.md](SECURITY.md)).

## Instalar o actualizar

1. Descarga `mt-well-known-<versión>.zip` de la última versión en [Releases](https://github.com/MasterTutoriales/mt-well-known/releases) y comprueba su firma.
2. WordPress › Plugins › Añadir plugin › Subir plugin › elegir el .zip › **«Reemplazar el actual por el subido»**.
3. Ajustes › MT Well-Known: activa solo los archivos que necesites.

## Reglas del repositorio

- Repositorio **público**: cualquiera puede leer el código; solo el equipo de MasterTutoriales publica cambios.
- Nunca subir tokens, contraseñas, claves de API, correos, datos de suscriptores ni archivos `.env`.
- Cómo contribuir: [CONTRIBUTING.md](CONTRIBUTING.md).

## Licencia

MT Well-Known
Copyright (C) 2026 Angel I. Matos Rivas — https://mastertutoriales.com

Este plugin es software libre: puedes redistribuirlo y/o modificarlo
bajo los términos de la Licencia Pública General GNU (GPL) publicada
por la Free Software Foundation, ya sea la versión 3 de la Licencia
o (a tu elección) cualquier versión posterior.

Se distribuye SIN NINGUNA GARANTÍA. Consulta el archivo
[LICENSE](LICENSE) para ver el texto completo.

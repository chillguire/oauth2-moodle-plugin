* https://github.com/bshaffer/oauth2-server-php
* **OAuth provider settings**
---
1. GET `/local/oauth/login.php`
	* `?client_id={{client_id}}&response_type=code`
2. Moodle redirects to the external app with `?code={{code}}` (GET)
3. POST `/local/oauth/token.php`
``` json
// request
{
	"code": "55c057549f29c428066cbbd67ca6b17099cb1a9e", 
	"client_id": "{{client_id}}", 
	"client_secret": 
	"{{client_secret}}", 
	"grant_type": "authorization_code",
	"scope": "user_info",
}
// response
{
	"access_token": "{{access_token}}",
	"expires_in": 3600,
	"token_type": "Bearer",
	"scope": "user_info",
	"refresh_token": "{{refresh_token}}"
}
```
4. POST `/local/oauth/user_info.php`
``` json
{
	"access_token": "79d687a0ea4910c6662b2e38116528fdcd65f0d1"
}
```
## To do
* verificar requests endpoints sin tener cookie
## Consideraciones
* Si se esta usando un proxy o tunel http agregar esta configuracion al `config.php` del moodle
``` php
// reemplazar el wwwroot que ya este en el config
$CFG->wwwroot = 'https://66ac-181-208-58-162.ngrok-free.app/moodle'; // Use your ngrok URL here of course.
$CFG->sslproxy = true;
```
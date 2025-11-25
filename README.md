# Smart Life Control PHP

SDK em PHP para integrar e controlar dispositivos **Smart Life / Tuya Cloud** via API oficial.

Permite:

* Obter token da Tuya Cloud
* Listar dispositivos vinculados ao seu usuário
* Consultar status
* Enviar comandos (ligar, desligar, ajustar, etc.)
* Usar assinatura HMAC-SHA256 conforme documentação oficial

---

## 📦 Instalação

Via Composer:

```bash
composer require diogodourado/smartlife-control-php
```

---

## ⚙️ Configuração

Antes de usar, crie um projeto na **Tuya IoT Platform** e obtenha:

* `Access ID`
* `Access Secret`
* Região/endpoint correto

  * `https://openapi.tuyaus.com` (USA)
  * `https://openapi.tuyacn.com` (China)
  * `https://openapi.tuyaeu.com` (Europa)
* UID do usuário (obtido ao vincular o app Smart Life)

Edite:

```
examples/config.php
```

Exemplo:

```php
return [
    'accessId'     => 'SEU_ACCESS_ID',
    'accessSecret' => 'SEU_ACCESS_SECRET',
    'endpoint'     => 'https://openapi.tuyaus.com',
    'tokenFile'    => __DIR__ . '/smartlife_token.json',
    'userId'       => 'SEU_UID_TUYA',
];
```

---

## ▶️ Fluxo básico

### 1) Obter o token e salvar

```bash
php examples/get_token.php
```

Isso salva automaticamente o token em:

```
examples/smartlife_token.json
```

### 2) Listar dispositivos

```bash
php examples/list_devices.php
```

### 3) Ligar / Desligar um dispositivo

```bash
php -S localhost:8000 -t examples
```

Depois acesse no navegador:

```
http://localhost:8000/toggle_device.php?deviceId=SEU_DEVICE_ID&on=1
http://localhost:8000/toggle_device.php?deviceId=SEU_DEVICE_ID&on=0
```

---

## 🧰 Estrutura do projeto

```
src/
  SmartlifeClient.php
  SmartlifeTokenStore.php

examples/
  config.php
  get_token.php
  list_devices.php
  toggle_device.php

README.md
composer.json
LICENSE
```

---

## 🛠 Tecnologias usadas

* PHP 8+
* Curl
* HMAC-SHA256
* Tuya OpenAPI v1.0

---

## 📌 Melhorias futuras

Estas são possíveis evoluções planejadas para versões futuras:

* Suporte a WebSockets (receber status em tempo real)
* Dashboard com Bootstrap
* Listagem + status + controle em tempo real

---

## 👤 Autor

**Desenvolvido por:**
**Diogo Dourado**

📧 **[diogo@dourado.net](mailto:diogo@dourado.net)**
GitHub: [https://github.com/diogodourado](https://github.com/diogodourado)

---

## 📄 Licença

Este projeto é distribuído sob a licença **MIT**.

# Ksher payment demo (PHP)

A small test project from March 2023: it tries the Ksher payment API (Thailand) with plain PHP.
It is based on Ksher's PHP SDK. It is **not maintained**, and it is not a shop: no database, no order handling.

| File | What it does |
|---|---|
| `demo_html.php` | Form for a QR payment (PromptPay, Alipay, WeChat, AirPay, TrueMoney) and for the payment page |
| `demo_pay.php` | Sends the order to Ksher and shows the QR code or the link |
| `demo_notify.php` | Receives the payment result from Ksher and checks its signature |
| `notify_test.php`, `fail.php` | Only write what they receive into a file, for looking at it while testing |
| `ksher_pay_sdk.php` | Signing, checking and sending |

## Run

You need PHP 7.4 or newer with `openssl`, `curl` and `mbstring`, a Ksher merchant account and a public https address for the callback.
Keep the private key outside the web folder.

```bash
export KSHER_APPID=mch00000
export KSHER_PRIVATE_KEY_FILE=/absolute/path/merchant_private.pem
export KSHER_BASE_URL=https://your-public-address.example
php -S localhost:8000
```

Open <http://localhost:8000/demo_html.php>.

## Test

```bash
php tests/run.php
```

The tests check signatures and amounts without internet. Payments against the real Ksher API were last tried in 2023.

## Security

Earlier versions of this repository contained a merchant private key. It must be treated as public: do not use it again.

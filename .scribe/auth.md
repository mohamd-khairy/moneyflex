# Authenticating requests

To authenticate requests, include an **`Authorization`** header in the form **`"Basic {credentials}"`**.
The value of `{credentials}` should be your username/id and your password, joined with a colon (:),
and then base64-encoded.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Authenticate with the email and password of a user in the <code>users</code> table, sent as HTTP Basic credentials. Running <code>php artisan db:seed</code> creates <b>test@example.com</b> with the password <b>password</b>.

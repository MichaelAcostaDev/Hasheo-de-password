# Password Hashing with PHP

This is a simple educational exercise showing how to hash a password with PHP.

```php
$passwordHash = hash('sha256', $password);
```

PHP's `hash()` function creates a SHA-256 hash, so the password is not stored
as plain text.

## Benefits of password hashing

- Protects passwords if the database is compromised.
- Plain-text passwords are not stored.
- Uses a standard and widely supported algorithm.
- Keeps plain-text passwords out of the database.

This example is for learning purposes only.

# commonValidation

`commonValidation` is a chainable PHP library for validating values and uploaded files, collecting validation errors, sanitizing values, and hashing passwords.

## Installation

Include the library file and create an instance:

```php
include 'commonValidation.php';

$validation = new commonValidation();
```

Each validation method returns the same object, so checks can be chained. Use `__holdName()` to set the field label and `__holdValue()` to set the value being checked.

## Validation examples

### Email

```php
$validation->__holdName('Email')
    ->__holdValue($email)
    ->__isEmail()
    ->__required();
```

Or validate with the built-in `email` pattern:

```php
$validation->__holdName('Email')
    ->__holdValue($email)
    ->__matchPattern('email')
    ->__required();
```

### Name and numeric range

```php
$validation->__holdName('Username')
    ->__holdValue($username)
    ->__max(10)
    ->__isAlpha()
    ->__required();

$validation->__holdName('Age')
    ->__holdValue($age)
    ->__isInt()
    ->__min(18)
    ->__max(40)
    ->__required();
```

For string values, `__min()` and `__max()` check string length. For non-string values, they check numeric bounds. They do not count words.

### Password and confirmation

The built-in `password` pattern accepts 5–15 characters from letters, digits, and `-.;_!#@`:

```php
$validation->__holdName('Password')
    ->__holdValue($password)
    ->__matchPattern('password')
    ->__required();

$validation->__holdName('Confirm Password')
    ->__holdValue($confirmPassword)
    ->__confirmPassword($password, 'Password');
```

`__confirmPassword($value, $previousFieldName)` compares the currently held value with `$value` and uses the field name in its error message.

### Phone

The built-in `phone` pattern expects `123-456-7890`:

```php
$validation->__holdName('Phone Number')
    ->__holdValue($phone)
    ->__matchPattern('phone')
    ->__required();
```

### Optional comment

Omit `__required()` to leave a value optional. For strings, the limits below apply to string length, not word count:

```php
$validation->__holdName('Comment')
    ->__holdValue($comment)
    ->__min(300)
    ->__max(500);
```

## Available checks

- `__required()` — require a non-empty value or uploaded file.
- `__min($limit)`, `__max($limit)` — check string length or numeric bounds.
- `__isInt()`, `__isFloat()`, `__isAlpha()`, `__isAlphaNum()`, `__isUrl()`, `__isBool()`, `__isEmail()` — validate common value types and formats.
- `__matchPattern($name)` — validate against a named pattern.
- `__customPattern($pattern)` — validate against a custom regular-expression body; the library anchors it to the entire value.
- `__confirmPassword($value, $previousFieldName)` — compare the held value with another value.

Named patterns are `uri`, `url`, `alpha`, `words`, `alphanum`, `int`, `float`, `tel`, `text`, `file`, `folder`, `address`, `date_dmy`, `date_ymd`, `email`, `password`, and `phone`. Pattern matching uses the regular expressions defined in `commonValidation.php`.

## File upload validation

Pass the PHP upload array from `$_FILES` to `__file()`. Extensions are supplied without dots; the maximum size is in bytes.

```php
$validation->__holdName('Upload File')
    ->__file($_FILES['myFile'])
    ->__fileExt(['png', 'jpg', 'jpeg'])
    ->__maxSize(3145728)
    ->__required();
```

## Sanitizing values

`__purify()` applies `htmlspecialchars()` with UTF-8 and quote escaping. `__xss()` applies PHP's `FILTER_SANITIZE_STRING` filter, which is deprecated as of PHP 8.1. These helpers are not a replacement for context-appropriate output escaping or other security controls.

```php
$validation->__holdName('Comment')
    ->__holdValue($comment)
    ->__purify();

$sanitizedComment = $validation->_value;
```

## Password hashing

Use `__passwordHash()` to create a password hash and `__matchPassword()` to verify a password against a stored hash:

```php
$hash = $validation->__passwordHash($password);
$isValid = $validation->__matchPassword($password, $hash);
```

Store the returned hash, not the plaintext password.

## Reading validation results

- `__isSuccess()` returns `true` when there are no errors.
- `__getErrors()` returns the collected errors when validation has failed.
- `__displayErrors()` returns the errors as an HTML list. Escape or otherwise safely render error content in your application.
- `__result()` returns `true` on success; on failure it prints the errors and exits.

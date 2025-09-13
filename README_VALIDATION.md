# Form Validation Requirements

## Overview
This document outlines the validation requirements implemented for the AgriLink application forms.

## Validation Rules

### Phone Number
- **Requirement**: Must be exactly 10 characters
- **Format**: Only numeric digits (0-9)
- **Implementation**: 
  - HTML5: `pattern="[0-9]{10}"` and `maxlength="10"`
  - JavaScript: Real-time filtering to only allow digits
  - PHP: Server-side validation using `ctype_digit()` and length check

### Password
- **Requirement**: Must be at least 6 characters
- **Format**: Any characters allowed
- **Implementation**:
  - HTML5: `minlength="6"` and `maxlength="50"`
  - JavaScript: Real-time validation and strength indicator
  - PHP: Server-side length validation

## Implementation Details

### Client-Side Validation
- **HTML5 Attributes**: `required`, `minlength`, `maxlength`, `pattern`
- **JavaScript**: Real-time validation with visual feedback
- **CSS Classes**: `.valid` and `.invalid` for styling

### Server-Side Validation
- **PHP Functions**: `validate_password()` and `validate_phone()`
- **Error Handling**: Flash messages for validation failures
- **Database**: Validation before user creation

### Visual Feedback
- **Field Hints**: Display requirements next to field labels
- **Password Strength**: Real-time strength indicator (Weak/Medium/Strong)
- **Validation States**: Green border for valid, red for invalid fields

## Files Modified

### PHP Files
- `signup.php` - Added server-side validation and updated form attributes
- `login.php` - Added password validation
- `config/auth.php` - Added validation helper functions

### CSS Files
- `assets/css/style.css` - Added validation styles and field hints

### JavaScript Files
- `assets/js/app.js` - Added form validation functions

## Usage

The validation is automatically applied to:
1. **Signup Form** (`/signup.php`)
2. **Login Form** (`/login.php`)

All validation happens in real-time as users type, with final validation on form submission.

## Testing

To test the validation:
1. Try entering a phone number with less than 10 digits
2. Try entering a phone number with letters or special characters
3. Try entering a password with less than 6 characters
4. Submit forms with invalid data to see server-side validation

## Browser Support

- **Modern Browsers**: Full HTML5 validation support
- **Older Browsers**: JavaScript fallback validation
- **Mobile**: Touch-friendly validation with proper input types

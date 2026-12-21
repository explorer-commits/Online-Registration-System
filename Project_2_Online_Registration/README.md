# Online Application and Registration System

A complete, responsive **Online Application and Registration System** built for the Web Development Laboratory Assignment using **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP**.

## Technologies Used

- **HTML5**: Semantic form structure (`index.php`)
- **CSS3**: Responsive card layout, form styling, error/success states, and print styling (`style.css`)
- **JavaScript & jQuery (3.7.1)**: Client-side validation, real-time error clearing, password toggle, and reset handling (`script.js`)
- **PHP (8.0+)**: `POST` form processing, server-side validation, `htmlspecialchars()` output escaping, and formatted confirmation page

## Folder Structure

```text
Project_2_Online_Registration/
├── index.php    # Registration form & PHP POST handler + confirmation page
├── style.css    # Responsive styles and print stylesheet
├── script.js    # jQuery & JavaScript client-side validation
└── README.md    # Project documentation, PHP setup, and testing guide
```

## PHP Installation Requirements

- **PHP 8.0 or higher** (CLI with built-in development server).
- On Windows, install either:
  - [PHP for Windows](https://windows.php.net/download/) (and add the PHP folder to your System `PATH`), **or**
  - [XAMPP](https://www.apachefriends.org/) (includes PHP at `C:\xampp\php\php.exe`).

Verify installation:
```bash
php --version
```

## How to Run Locally

1. Open a terminal and navigate into the project folder:
   ```bash
   cd Project_2_Online_Registration
   ```
2. Start the PHP built-in development server:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and visit:
   ```text
   http://localhost:8000
   ```

## Testing Checklist

1. **Empty Form Submission**: Click **Submit** with blank fields → jQuery blocks submission and highlights all required fields.
2. **Invalid Email**: Enter `abc@invalid` → displays `"Please enter a valid email address."`
3. **Invalid Mobile Number**: Enter fewer than 10 digits → displays `"Please enter a valid 10-digit mobile number."`
4. **Password Mismatch**: Enter different values in Password and Confirm Password → displays `"Password and Confirm Password do not match."`
5. **Reset Functionality**: Click **Reset** → clears all inputs and removes validation error states.
6. **Successful Registration**: Fill all fields validly and click **Submit** → PHP processes the `POST` request, displays `"Registration Submitted Successfully!"`, shows all submitted details safely escaped with `htmlspecialchars()`, and hides passwords.

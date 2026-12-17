# Student Management System

## Project Description
A web application built with Laravel to manage student records. Students can be added through a form, listed, edited and deleted. The list can be filtered by course and sorted by name or course.

## Technologies Used
- PHP
- Laravel
- SQLite
- Eloquent ORM
- Blade
- Bootstrap

## Features
- Register a student with a form
- List all students
- Filter by course
- Sort by name or course
- Edit a student
- Delete a student
- Validation with error messages

## Installation Instructions
Make sure PHP, Composer and Git are installed first.

1. Clone the repository and open the project folder in the terminal
2. Install the dependencies:

```
composer install
```

3. Create a `.env` file by copying `.env.example`
4. Generate the application key:

```
php artisan key:generate
```

5. Create the database and add the sample data:

```
php artisan migrate --seed
```

If it asks to create the SQLite database file, type `yes`.

## How to Run the Project
```
php artisan serve
```

Then open `http://127.0.0.1:8000`. The home page goes to the student list.

## Database
The project uses SQLite, so there is no database server to install. The database is a file, `database/database.sqlite`, created when the migrations run.

- The migration creates the `students` table
- The seeder adds four sample students

To reset the database and add the sample students again:

```
php artisan migrate:fresh --seed
```

### Students Table
| Column | Notes |
|--------|-------|
| id | Added automatically |
| full_name | Required |
| date_of_birth | Required, must be in the past |
| email | Required |
| phone | Required |
| course | Required |
| student_number | Required, must be unique |

## Routes
| Method | URL | Description |
|--------|-----|-------------|
| GET | /students | List students |
| GET | /students/create | Add student form |
| POST | /students | Save a new student |
| GET | /students/{student}/edit | Edit student form |
| PUT | /students/{student} | Save changes |
| DELETE | /students/{student} | Delete a student |

There is no login, since it was an optional extra.

## Validation
All fields are required. The date of birth must be before today, the email must be valid, and the student number must be unique. When a rule is broken, the form shows an error message.

## Testing Instructions
1. Run `php artisan serve` and open `http://127.0.0.1:8000`
2. The four sample students should be in the list
3. Add a student with the form
4. Try adding a student with the same student number, an error should appear
5. Try leaving fields empty, errors should appear
6. Edit a student and save, the change should show in the list
7. Filter by course and sort by name or course
8. Delete a student

## References
- Laravel documentation: https://laravel.com/docs
- Bootstrap documentation: https://getbootstrap.com/docs/5.3

AI tools (Claude) were used for learning, clarifying concepts, debugging, suggesting and improving the code.
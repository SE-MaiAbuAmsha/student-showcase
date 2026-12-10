# Women in Tech · Student Showcase

A full-stack web platform where students of the Paper Airplanes _Women in Tech_ program publish their projects, and visitors can browse them by category.

🔗 **Live Demo:** [Visit Student Showcase Live](https://student-showcase-production-9c944c0f.up.railway.app)

## MVP Features

- **For Visitors:** Browse all projects, search, filter by category, and view project details without needing an account.
- **For Students:** Sign up, log in, and publish/edit/delete **their own** projects with a live card preview.
- **Security & Access Control:** Session-based authentication (`HttpOnly`, `Secure`, `SameSite=None` cookies) with strict server-side ownership verification on all create, update, and delete operations.

## Screenshots

|                Home Page                |                  Browse Projects                  |
| :-------------------------------------: | :-----------------------------------------------: |
| ![Home Page](docs/screenshots/home.png) | ![Browse Projects](docs/screenshots/projects.png) |

|                 Student Profile                  |                 Share / Edit Project                 |
| :----------------------------------------------: | :--------------------------------------------------: |
| ![Student Profile](docs/screenshots/profile.png) | ![Share Project](docs/screenshots/share-project.png) |

## Tech Stack

| Layer      | Technology                               |
| ---------- | ---------------------------------------- |
| Front end  | React 19 (Vite), React Router            |
| Back end   | PHP 8 with PDO, RESTful JSON API         |
| Database   | MySQL                                    |
| Deployment | Railway (Frontend, PHP API & MySQL)      |
| Fonts      | Fraunces and DM Sans (via `@fontsource`) |

## Getting Started

### Front end

Requirements: Node.js 20 or newer.

```bash
cd frontend
npm install
npm run dev
```

### Back end (Local Development)

1. Install XAMPP and start Apache and MySQL.
2. Import `database/schema.sql` with phpMyAdmin.
3. Copy the `api` folder to `htdocs/api`.

## Pages and routes

| Route               | Access    | Purpose                              |
| ------------------- | --------- | ------------------------------------ |
| `/`                 | Everyone  | Home: hero, featured projects, about |
| `/projects`         | Everyone  | Browse with search and filter        |
| `/projects/:id`     | Everyone  | Project details                      |
| `/login`, `/signup` | Guests    | Authentication                       |
| `/profile`          | Logged in | My projects                          |
| `/share-project`    | Logged in | Publish a project                    |
| `/edit-project/:id` | Owner     | Edit or delete a project             |

## User flow

![User Flow Diagram](student_showcase_flow.png)

## Data model

| Table        | Columns                                                                                      |
| ------------ | -------------------------------------------------------------------------------------------- |
| `students`   | id, name, email (unique), password_hash, created_at                                          |
| `categories` | id, name (unique)                                                                            |
| `projects`   | id, student_id, category_id, title, description, image_url, github_url, demo_url, created_at |

## API

| Method | Endpoint                    | Auth  | Purpose                     |
| ------ | --------------------------- | ----- | --------------------------- |
| POST   | `register.php`              | No    | Create an account           |
| POST   | `login.php`                 | No    | Log in                      |
| POST   | `logout.php`                | Yes   | Log out                     |
| GET    | `me.php`                    | Yes   | Check active session        |
| GET    | `projects.php?category=&q=` | No    | List with filter and search |
| GET    | `project.php?id=`           | No    | Get single project details  |
| POST   | `create_project.php`        | Yes   | Publish a new project       |
| POST   | `update_project.php`        | Owner | Update an existing project  |
| DELETE | `delete_project.php?id=`    | Owner | Delete a project            |

Errors return `{"error": "message"}` with a suitable HTTP status code.

## Project structure

```text
student-showcase/
├── frontend/
│   └── src/
│       ├── components/   # Navbar, Footer, Layout, Hero, PlaneField, ProjectCard, ProjectForm...
│       ├── pages/        # Home, Projects, ProjectDetails, Profile, ShareProject, EditProject, Login, SignUp
│       ├── data/         # Categories & constants
│       └── assets/       # Project illustrations & fallback mockups
├── api/                  # PHP endpoints & PDO database connection
└── database/             # SQL schema & seed data
```

## Design notes

- **Palette:** Navy `#0D1C42`, Blue `#22396F`, Cream `#FCF1D0`, Ink `#010736`.
- **Branding:** Custom-designed logo mark (a folded "W" with a small paper airplane) created specifically for the _Women in Tech_ showcase.

## Known limitations

- No rate limiting on login attempts.
- Images are linked by external URLs (direct file uploads are out of scope for the MVP).

## Roadmap

- [x] Front end with responsive UI & live card preview
- [x] MySQL schema and seed data
- [x] Read endpoints and connecting the front end
- [x] Create, update and delete endpoints
- [x] Sessions, ownership checks and validation
- [x] Testing, security checklist and final polish
- [x] Full-stack cloud deployment on Railway

## Credits

Built by **Mai Abu Amsha** as the final project of the Web Development 2 course in the Paper Airplanes _Women in Tech_ program.

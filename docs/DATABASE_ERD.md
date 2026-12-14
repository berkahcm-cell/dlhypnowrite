# Database ERD

Diagram ini merangkum relasi inti. Nama tabel mengikuti migration di `database/migrations`.

```mermaid
erDiagram
    USERS ||--o{ COURSES : "mengampu"
    USERS ||--o{ ENROLLMENTS : "mengikuti"
    USERS ||--o{ SUBMISSIONS : "mengumpulkan"
    USERS ||--o{ REFLECTIONS : "menulis"
    USERS ||--o{ PORTFOLIOS : "memiliki"
    USERS ||--o{ RESEARCH_IDEAS : "mengusulkan"
    USERS ||--o{ PWA_DEVICES : "mendaftarkan"

    ACADEMIC_YEARS ||--o{ CLASSES : "menaungi"
    COURSES ||--o{ CLASSES : "memiliki"
    CLASSES ||--o{ ENROLLMENTS : "menerima"
    CLASSES ||--o{ LEARNING_MATERIALS : "berisi"
    CLASSES ||--o{ ASSIGNMENTS : "memiliki"
    CLASSES ||--o{ DISCUSSION_TOPICS : "memiliki"

    MATERIAL_CATEGORIES ||--o{ LEARNING_MATERIALS : "mengkategorikan"
    LEARNING_MATERIALS ||--o{ MATERIAL_PROGRESS : "dipantau"
    HYPNO_CONTENTS ||--o{ AUDIO_HISTORIES : "diputar"

    ASSIGNMENTS ||--o{ SUBMISSIONS : "menerima"
    SUBMISSIONS ||--o{ SUBMISSION_VERSIONS : "menyimpan"
    ASSIGNMENTS ||--o{ RUBRICS : "memiliki"
    RUBRICS ||--o{ RUBRIC_CRITERIA : "memiliki"

    DISCUSSION_TOPICS ||--o{ DISCUSSION_POSTS : "berisi"
    DISCUSSION_POSTS ||--o{ DISCUSSION_LIKES : "mendapat"

    PORTFOLIO_CATEGORIES ||--o{ PORTFOLIOS : "mengkategorikan"

    RESEARCH_IDEAS ||--o{ RESEARCH_PROPOSALS : "dikembangkan"
    RESEARCH_PROPOSALS ||--o{ RESEARCH_PROPOSAL_SECTIONS : "memiliki"
    RESEARCH_PROJECTS ||--o{ RESEARCH_MEMBERS : "memiliki"
    RESEARCH_PROJECTS ||--o{ RESEARCH_TASKS : "memiliki"
    RESEARCH_PROJECTS ||--o{ RESEARCH_MILESTONES : "memiliki"
    RESEARCH_PROJECTS ||--o{ RESEARCH_DATASETS : "menyimpan"
    RESEARCH_PROJECTS ||--o{ RESEARCH_ACTIVITY_LOGS : "mencatat"

    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string identifier UK
        boolean is_active
        timestamp last_login_at
    }

    COURSES {
        bigint id PK
        string code UK
        string name
        string slug UK
        int credits
        int semester
        bigint lecturer_id FK
        boolean is_published
    }

    CLASSES {
        bigint id PK
        bigint course_id FK
        bigint academic_year_id FK
        bigint lecturer_id FK
        string code UK
        string enrollment_code UK
        boolean is_active
    }

    ENROLLMENTS {
        bigint id PK
        bigint class_id FK
        bigint user_id FK
        string status
    }

    ASSIGNMENTS {
        bigint id PK
        bigint class_id FK
        bigint created_by FK
        string title
        timestamp due_at
        decimal max_score
    }

    SUBMISSIONS {
        bigint id PK
        bigint assignment_id FK
        bigint user_id FK
        string status
        decimal score
        text feedback
    }

    RESEARCH_IDEAS {
        bigint id PK
        bigint user_id FK
        string title
        string status
        bigint reviewed_by FK
    }

    PWA_DEVICES {
        bigint id PK
        bigint user_id FK
        string device_id UK
        boolean is_active
        json push_subscription
    }
```

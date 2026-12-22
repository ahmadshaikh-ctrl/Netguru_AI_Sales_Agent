# Netguru AI Sales Agent 🤖

### Intelligent AI-Powered Sales Management Platform

An intelligent, database-driven sales management platform that combines modern web technologies, relational database architecture, and Generative AI to streamline sales operations and support smarter business decisions.

Netguru AI Sales Agent is designed to help sales teams manage customer relationships, track potential leads, monitor sales opportunities, organize meetings, and automate sales-related insights through an integrated AI assistant.

## Overview

Managing sales operations involves handling large amounts of customer information, tracking business opportunities, maintaining communication records, and ensuring timely follow-ups.

Netguru AI Sales Agent addresses these challenges through a centralized sales management system powered by MySQL and Google's Gemini AI.

The application retrieves relevant information from its relational database and provides context-aware AI responses, allowing sales representatives to access meaningful business insights through natural language queries.

## Key Features

- **Interactive Sales Dashboard:** Centralized overview of customers, leads, sales opportunities, and business activities.
- **Customer Management:** Organize and maintain customer information and company records.
- **Lead Tracking:** Monitor potential customers, lead sources, statuses, and assigned sales representatives.
- **Sales Pipeline:** Manage and monitor business opportunities throughout the sales process.
- **Meeting Management:** Organize meetings and maintain sales-related schedules.
- **AI Sales Assistant:** Interact with sales data using natural language queries.
- **AI-Powered Recommendations:** Generate actionable sales insights and identify leads requiring attention.
- **Follow-up Management:** Monitor follow-up activities and sales tasks.
- **Database-Driven Operations:** Retrieve and manage application information through a centralized relational database.

## Technology Stack

| Technology        | Purpose                              |
| ----------------- | ------------------------------------ |
| PHP               | Backend development and API handling |
| MySQL             | Relational database management       |
| HTML5             | Application structure                |
| CSS3              | User interface styling               |
| JavaScript        | Frontend interactions                |
| Google Gemini API | Generative AI integration            |
| PDO               | Secure database connectivity         |
| Composer          | PHP dependency management            |
| Git & GitHub      | Version control                      |

## AI Integration

One of the core components of this project is its integration with Google's Gemini API.

Unlike a basic chatbot that generates generic responses, the AI assistant is designed to work with relevant information retrieved from the application's MySQL database.

### AI Capabilities

- Natural language interaction with sales information.
- Database-driven customer and lead insights.
- Identification of leads requiring attention.
- Sales recommendations and follow-up suggestions.
- Context-aware responses based on existing business records.
- Structured responses for improved readability.

**AI Architecture:**

`User Query → PHP Backend → Sales Context Retrieval → Gemini API → AI Response`

The AI assistant supports decision-making while business-critical database operations remain under application-level control.

## Database Architecture

The application uses MySQL as its centralized relational database management system.

Its database architecture is designed around real-world sales management entities and their relationships.

Core database entities include:

- Customers
- Companies
- Leads
- Sales Representatives
- Conversations
- Messages
- Meetings
- Sales Opportunities
- Follow-up Tasks
- AI Actions

### Database Design Focus

- Relational data modeling.
- Primary and foreign key relationships.
- Data integrity and consistency.
- Normalized database structure.
- Duplicate lead prevention.
- Structured sales activity records.
- Database-driven reporting and information retrieval.

**Database:** `netguru_sales`

## Backend Architecture

The backend is developed using PHP with a modular structure that separates different responsibilities.

- **API Layer:** Handles application requests.
- **Configuration:** Manages application and database settings.
- **Models:** Handle database-related operations.
- **Services:** Manage AI integration and sales context retrieval.
- **Helpers:** Provide reusable backend functionality.

This separation makes the application easier to maintain and extend.

## Security

Security considerations include:

- Environment-based configuration for sensitive credentials.
- PDO prepared statements for database queries.
- Separation of frontend and backend responsibilities.
- Backend-controlled API communication.
- Protection of sensitive configuration files.

## Project Structure

```text
netguru-sales/
│
├── backend/
│   ├── api/
│   ├── config/
│   ├── helpers/
│   ├── models/
│   └── services/
│       ├── GeminiService.php
│       └── SalesContextService.php
│
├── database/
│   └── netguru_sales.sql
│
├── frontend/
│   ├── assets/
│   ├── components/
│   ├── includes/
│   ├── pages/
│   └── index.php
│
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── index.php
└── README.md
```

## Future Development

The architecture is intended to support further development and integration.

- **React + Vite:** Transition towards a more interactive and modern frontend experience.
- **Slack Integration:** Connect the AI sales assistant with Slack for sales-team communication and workflow support.
- **Role-Based Authentication:** Introduce secure access levels for administrators and sales representatives.
- **AI Task Management:** Expand the assistant to support task-related workflows and authorized business actions.
- **Advanced Analytics:** Introduce richer sales performance reporting and visualizations.

## Installation & Setup

### Prerequisites

- PHP 8.2 or compatible version.
- MySQL.
- XAMPP.
- Composer.
- Google Gemini API key.

### 1. Clone Repository

```bash
git clone YOUR_REPOSITORY_URL
cd netguru-sales
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

Create a local `.env` file using `.env.example`.

Configure your database credentials and Gemini API key according to the environment variables expected by the application.

### 4. Import Database

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin.
3. Create a database named `netguru_sales`.
4. Import `database/netguru_sales.sql`.

### 5. Run Application

Place the project inside the XAMPP `htdocs` directory and open:

```text
http://localhost/netguru-sales/
```

---

## Developer

**Ahmad**

Computer Science Student |  HITMS

Interested in backend development, database engineering, AI integration, and modern web application development.

---

*Netguru AI Sales Agent | Intelligent Insights. Smarter Sales. Better Decisions.*

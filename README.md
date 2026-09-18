# Jobspot

A professional services marketplace designed to connect clients with qualified service providers while creating additional income opportunities for professionals.

Jobspot is designed around a simple idea: professionals should be able to create a presence on the platform, become discoverable by people who need their services, receive client opportunities, and earn through additional platform-provided tasks.

## Live Demo
https://builds.iceiy.com/jobspot

## Screenshots
![Homepage](/assets/screenshots/home.png)
![Services](/assets/screenshots/services.png)
![Register](/assets/screenshots/register.png)
![Login](/assets/screenshots/login.png)

## Concept

The platform is intended for professionals and service providers across different industries, including:

* Doctors
* Lawyers
* Dentists
* Dermatologists
* E-commerce vendors
* Other qualified service providers

Professionals can onboard onto the platform, create service profiles, and become discoverable by potential clients.

The platform also provides additional task-based earning opportunities, allowing eligible users to complete tasks provided by the platform and earn from their participation.

## Core Platform Concepts

### Professional Onboarding

Professionals can create accounts and establish service profiles containing relevant information about their expertise and offerings.

### Service Discovery

Clients can discover professionals and services based on the type of service they need.

### Client Connections

The platform is designed to facilitate connections between clients and service providers, creating opportunities for professionals to acquire new customers.

### Professional Opportunities

Beyond client acquisition, eligible professionals can participate in platform-provided tasks and earn additional income.

### Administration

Administrative functionality provides a central point for managing users, services, platform content, and other operational aspects of the marketplace.

## Current Implementation

The current repository is an earlier implementation of the Jobspot concept and demonstrates several of the platform's core technical foundations, including:

* User registration and authentication
* Role-based access control
* Service/job discovery
* Search and filtering
* Application and interaction workflows
* Administrative management
* Responsive user interface
* Database relationships
* Notifications
* Payment integration
* Cloud-based file storage

The product concept is evolving toward a broader professional-services marketplace rather than a conventional employment/job board.

## Architecture

Jobspot is built using a custom PHP framework developed to provide the application's core backend architecture.

The application separates responsibilities across areas such as:

```text
HTTP Request
     │
     ▼
   Router
     │
     ▼
 Middleware
     │
     ▼
 Controllers
     │
     ├── Validation
     ├── Services
     ├── Models
     └── Business Logic
     │
     ▼
 Database / External Services
     │
     ▼
 HTTP Response
```

This project has also served as a practical environment for testing and evolving the custom framework.

## Technologies

### Frontend

* HTML
* CSS
* Bootstrap
* JavaScript
* Font Awesome
* SweetAlert2

### Backend

* PHP
* Custom PHP framework
* MySQL / SQL
* Composer

### Infrastructure & Services

* Redis
* Cloudinary
* Firebase
* PHPMailer
* Flutterwave

## Engineering Highlights

The project focuses on practical full-stack engineering concerns including:

* Authentication and authorization
* Role-based access control
* Relational database design
* Search and filtering
* Secure server-side processing
* External service integrations
* Responsive interface design
* Caching
* Notifications
* Payment processing

## Local Development

Clone the repository:

```bash
git clone https://github.com/D-exceptional/jobspot.git
cd jobspot
```

Install PHP dependencies:

```bash
composer install
```

Create the environment file:

```bash
cp .env.example .env
```

Configure the required database and external service credentials in `.env`.

Create the database and import the schema located in:

```text
/database/schema.sql
```

The application requires appropriate configuration for any external services enabled in the environment.

> Never commit production credentials, API secrets, private keys, or other sensitive configuration to the repository.

## Live Demo

The original implementation has previously been deployed as a demonstration application.

The current repository should be treated primarily as a development and engineering showcase while the broader Jobspot product concept continues to evolve.

## Why I Built This

Jobspot was created to explore a marketplace model where professionals can be connected with people who need their services while also having additional opportunities to earn through the platform.

The project provides a practical environment for exploring marketplace architecture, authentication, service discovery, user roles, payments, notifications, and third-party integrations.

## Project Status

Jobspot is an evolving project.

The current codebase represents an earlier stage of the platform, while the product direction is being expanded toward a professional-services marketplace with client acquisition and task-based earning opportunities.

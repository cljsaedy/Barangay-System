# Barangay New Era Management System

A Laravel-based academic barangay management system developed as a school project, using **Barangay New Era** as the sample barangay context.

The system provides a centralized web application for managing resident records, households, documents, blotter cases, business permits, barangay officials, committees, users, and reports.

## Features

### 👥 Resident Management

- Manage resident records
- View resident information and statistics
- Manage household relationships
- Restore deleted resident records

### 🏠 Household Management

- Create and manage household records
- View household members
- Add and remove household members
- Track household information

### 📄 Document Issuance

- Manage issued barangay documents
- Track document records
- Print documents
- Restore and manage deleted records

### ⚖️ Blotter Management

- Record blotter cases
- Manage case information and status
- Attach supporting evidence
- View and print blotter records
- Restore and manage deleted records

### 💼 Business Permits

- Manage business permit records
- View permit statistics
- Track active permits
- Renew permits
- Print permits

### 👤 Barangay Officials

- Manage barangay official records
- Record positions and status
- View official information

### 🏛️ Committees

- Manage barangay committees
- Record committee information
- Assign committee chairpersons
- Attach supporting files

### 🔐 User and Role Management

- User authentication
- User management
- Role-based access
- Support for different system roles
- Activity logging

### 📊 Dashboard and Reports

- View system statistics
- Resident and household statistics
- Document statistics
- Blotter statistics
- Business permit statistics
- Generate reports
- Export data to Excel

### 💾 Data Management

- Soft-delete functionality
- Restore deleted records
- Permanent deletion for authorized users
- Database backup functionality

## Technologies Used

- **PHP**
- **Laravel 13**
- **Blade** — server-side templating
- **MySQL** — database
- **Vite** — frontend asset development
- **Maatwebsite Excel** — Excel export
- **Simple QrCode** — QR code generation
- **Yajra Laravel DataTables** — data tables
- **Pest** — testing

## Screenshots

### Login

![Login](screenshots/Screenshot_1.png)

### Dashboard

![Dashboard](screenshots/Screenshot_2.png)

### Resident Management

![Resident Management](screenshots/Screenshot_3.png)

### Document Management

![Document Management](screenshots/Screenshot_4.png)

### Blotter Management

![Blotter Management](screenshots/Screenshot_5.png)

### Business Permits

![Business Permits](screenshots/Screenshot_6.png)

### Household Management

![Household Management](screenshots/Screenshot_7.png)

### Barangay Officials

![Barangay Officials](screenshots/Screenshot_8.png)

### Committees

![Committees](screenshots/Screenshot_9.png)

### Reports

![Reports](screenshots/Screenshot_10.png)

### Permit Sample

![User and Role Management](screenshots/Screenshot_11.png)

## Project Structure

```text
Barangay-System/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md
```

## Sample Data

The system is populated with **seeded/sample data** for demonstration and testing purposes.

The project uses **Barangay New Era** as its sample barangay context, based on the barangay where our school is located.

Resident, household, business, document, blotter, and other operational records shown in the application are generated/sample data rather than an actual operational barangay database.

Publicly available information was used for the sample barangay officials displayed in the system.

## Project Context

This project was developed as an **academic school project** focused on building a web-based information management system for a barangay setting.

The system brings multiple barangay administrative functions together into one application, covering records management, document issuance, blotter management, business permits, officials, committees, user roles, and reporting.

## Status

Completed academic project.

# Procurement Management System

A modern Procurement Management System built with Laravel 12 and Filament 4, designed to streamline purchasing workflows through structured approval processes, purchase orders, vendor management, and goods receipt tracking.

---

## 🚀 Overview

![Dashboard](public/images/Screenshot_1.png)

<p align="center">
    <img src="public/images/Screenshot_2.png" width="49%" />
    <img src="public/images/Screenshot_3.png" width="49%" />
</p>

This project simulates a real-world procurement workflow commonly used in organizations to manage purchasing activities efficiently and transparently.

The system focuses on role-based authorization, approval workflows, audit trails, and procurement lifecycle management from request creation to goods receipt.

---

## ✨ Key Features

### 📝 Purchase Request Management

- Create and manage purchase requests
- Draft and submission workflow
- Automatic Purchase Request Number generation
- Request history and tracking

### ✅ Approval Workflow

- Multi-level approval process
- Manager approval
- Finance approval
- Rejection with notes
- Complete approval history tracking

### 🏢 Vendor Management

- Vendor registration and management
- Automatic Vendor Code generation
- Contact and address management

### 📦 Purchase Order Management

- Create Purchase Orders from approved requests
- Automatic PO Number generation
- Purchase Order status tracking
- Vendor assignment

### 🚚 Goods Receipt Management

- Record received goods
- Quantity and price tracking
- Purchase Order fulfillment monitoring

### 🔐 Role-Based Access Control

- Admin
- Employee
- Manager
- Finance
- Purchasing

Permissions are managed using Spatie Laravel Permission and enforced throughout the application.

### 📊 Dashboard Analytics

- Procurement statistics overview
- Purchase Request analytics
- Purchase Order analytics
- Goods Receipt analytics
- Pending approval monitoring

### 📋 Audit Trail

- Complete approval history
- Approval timestamps
- Rejection notes
- User activity tracking

---

## 🔄 Procurement Workflow

```text
Employee
    ↓
Create Purchase Request
    ↓
Manager Approval
    ↓
Finance Approval
    ↓
Purchasing Review
    ↓
Purchase Order Creation
    ↓
Goods Receipt
    ↓
Completed
```

---

## 🛠 Tech Stack

- Laravel 12
- Filament 4
- PHP 8.3
- PostgreSQL
- Spatie Laravel Permission
- Tailwind CSS
- Alpine.js

---

## 📸 Purpose

This project was built as a portfolio to demonstrate:

- Laravel application architecture
- Multi-role authorization
- Procurement workflow implementation
- Approval process management
- Database design & relationships
- Filament admin panel development
- Audit trail implementation
- Enterprise application concepts

---

## 👨‍💻 Author

Fakhri Muzakki

Full Stack Developer Portfolio Project

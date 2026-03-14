<?php 

session_start(); 

require_once "../superadmin/admin_guard.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo isset($pageTitle) ? $pageTitle : "Superadmin"; ?></title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />
  <style>
    body {
      font-family: "Showcase Sans Mini", sans-serif;
      background-color: #020817;
      color: #f8fafc;
      min-height: 100vh;
      display: flex;
      
    }
    /* Sidebar */
    .sidebar {
      width: 260px;
      background-color: #0f172a;
      display: flex;
      flex-direction: column;
      padding: 1rem 0;
      box-shadow: 4px 0 12px rgba(0,0,0,0.5);
      position: sticky;       
      top: 0;                
      left: 0;
      height: 100vh;    
      overflow-y: auto; 
    }
    .sidebar .nav-link {
      color: #cbd5e1;
      font-weight: 500;
      padding: 0.75rem 1.25rem;
      border-radius: 8px;
      margin: 0.25rem 1rem;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: #1e293b;
      color: #03dac6;
    }
    .sidebar h4 {
      color: #bb86fc;
      font-weight: 600;
      padding-left: 1.25rem;
      margin-bottom: 1rem;
    }
    /* Header */
    .header {
      background-color: #0f172a;
      padding: 0.75rem 1.5rem;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.6);
    }
    .header .profile {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .header img {
      height: 40px;
      width: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #03dac6;
    }
    .header span {
      font-weight: 600;
      color: #f8fafc;
    }
    /* Content area */
    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .main {
      flex: 1;
      padding: 2rem;
      background-color: #020817;
    }
     h2 {
      color: #bb86fc;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    .card {
      background-color: #0f172a;
      border: none;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.6);
      margin-bottom: 2rem;
    }
    .card h5 {
      color: #f8fafc;
      font-weight: 600;
    }
    .progress {
      height: 8px;
      border-radius: 5px;
    }
    .badge {
      font-size: 0.85rem;
    }
    .table {
      color: #f8fafc;
    }
    .table-dark thead {
      background-color: #1e293b;
    }
    .table-dark tbody tr:hover {
      background-color: #2d3748;
    }
    .btn-action {
      border-radius: 25px;
      font-size: 0.85rem;
      margin-right: 5px;
    }
    .btn-edit {
      background-color: #03dac6;
      color: #000;
    }
    .btn-edit:hover {
      background-color: #00bfa5;
      color: #fff;
    }
    .btn-delete {
      background-color: #cf6679;
      color: #fff;
    }
    .btn-delete:hover {
      background-color: #b00020;
    }
    .btn-status {
      background-color: #bb86fc;
      color: #fff;
    }
    .btn-status:hover {
      background-color: #9b59b6;
    }
        
    .btn-suspend {
      background-color: #f59e0b;
      color: #000;
    }
    .btn-suspend:hover {
      background-color: #d97706;
      color: #fff;
    }
    .btn-role {
      background-color: #bb86fc;
      color: #fff;
    }
    .btn-role:hover {
      background-color: #9b59b6;
    }
    .btn-view {
      background-color: #4ade80;
      color: #000;
    }
    .btn-view:hover {
      background-color: #22c55e;
      color: #fff;
    }
    .btn-attendees {
      background-color: #f59e0b;
      color: #000;
    }
    .btn-attendees:hover {
      background-color: #d97706;
      color: #fff;
    }
    .btn-review {
      background-color: #03dac6;
      color: #000;
    }
    .btn-review:hover {
      background-color: #00bfa5;
      color: #fff;
    }
    .btn-escalate {
      background-color: #f59e0b;
      color: #000;
    }
    .btn-escalate:hover {
      background-color: #d97706;
      color: #fff;
    }
    .btn-create {
      background-color: #03dac6;
      color: #000;
    }
    .btn-create:hover {
      background-color: #00bfa5;
      color: #fff;
    }
    .btn-members {
      background-color: #4ade80;
      color: #000;
    }
    .btn-members:hover {
      background-color: #22c55e;
      color: #fff;
    }
     .btn-activate {
      background-color: #9098dfff;
      color: #000;
    }
     .btn-activate:hover {
      background-color: #394cffff;
      color: #fff;
    }
    
  </style>
</head>
<body>


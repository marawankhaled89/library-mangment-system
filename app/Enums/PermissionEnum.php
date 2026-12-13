<?php

namespace App\Enums;

enum PermissionEnum :string
{
     // Admin permissions
    case ManageSuppliers = 'manage_suppliers';
    case ManagePlans = 'manage_plans';
    case ManageCategories = 'manage_categories';
    case ManageSettings = 'manage_settings';
    case ManageLibrarians = 'manage_librarians';
    case AuditLedger = 'audit_ledger';

    // Librarian permissions
    case UsePos = 'use_pos';
    case ManageBorrowings = 'manage_borrowings';
    case ManageReturns = 'manage_returns';
    case ManageReservations = 'manage_reservations';
    case AdjustStock = 'adjust_stock';
    case ManageCashDrawer = 'manage_cash_drawer';

    // Member permissions
    case BrowseCatalogue = 'browse_catalogue';
    case CreateReservations = 'create_reservations';
    case PlaceOrders = 'place_orders';
    case ViewOwnRecords = 'view_own_records';
}

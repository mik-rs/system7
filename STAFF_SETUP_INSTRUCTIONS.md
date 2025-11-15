# Staff Management Setup Instructions

## 🚀 Quick Setup

### Step 1: Run SQL Script

1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Select your database (e.g., `bluelife_db`)
3. Go to the **SQL** tab
4. Copy and paste the entire content from: `sql/create_staff_table.sql`
5. Click **Go** to execute

This will:
- Create the `staff_accounts` table
- Add a default admin account with:
  - **Email:** admin@bluelife.com
  - **Password:** password
  - **Role:** admin

### Step 2: Access Staff Management

1. Login as admin using the credentials above
2. Go to **Staff Management** from the sidebar
3. You can now:
   - ✅ Add new staff members
   - ✅ Edit existing staff
   - ✅ Remove staff (with safety checks)
   - ✅ Search and filter staff
   - ✅ View statistics

## 📋 Table Structure

```sql
staff_accounts
├── id (Primary Key)
├── email (Unique)
├── password (Hashed)
├── first_name
├── last_name
├── role (admin/staff)
├── contact
├── status (active/inactive/on_leave)
├── join_date
├── created_at
└── updated_at
```

## 🔒 Security Features

- ✅ Admin-only access
- ✅ Password hashing (bcrypt)
- ✅ Cannot delete yourself
- ✅ Cannot delete the only admin
- ✅ Email uniqueness check
- ✅ SQL injection protection

## 🎯 Features

### Add Staff
- Unique email validation
- Password hashing
- Role assignment (staff/admin)
- Status selection (active/inactive/on_leave)
- Contact information

### Edit Staff
- Update all fields
- Optional password change (leave blank to keep current)
- Email uniqueness validation

### Delete Staff
- Warning confirmation before deletion
- Cannot delete own account
- Cannot delete last admin
- Permanent deletion

### Search & Filter
- Search by name, email, or role
- Filter by role (all/admin/staff)
- Filter by status (all/active/inactive/on_leave)
- Reset button to clear filters

### Statistics
- Total Staff count
- Active Staff count
- On Leave count
- Administrators count

## ⚠️ Important Notes

1. **Default Admin Account:**
   - Change the default admin password after first login
   - Email: admin@bluelife.com
   - Password: password

2. **Separate from Customer Accounts:**
   - This is a dedicated staff management system
   - Staff accounts are stored in `staff_accounts` table
   - Customer accounts remain in `userinfo` and `user_profiles` tables

3. **Login System:**
   - You may need to update your login system to check both tables
   - Staff should login using credentials from `staff_accounts`
   - Customers use credentials from `userinfo`

## 🔄 Integration with Existing System

If you want staff members to also access the dashboard:

1. **Option A:** Keep staff in both tables (recommended for now)
2. **Option B:** Update login system to check both tables
3. **Option C:** Migrate all staff/admin from `userinfo` to `staff_accounts`

## 📞 Support

If you encounter any issues:
1. Check that the SQL was executed successfully
2. Verify database connection in `db_connection.php`
3. Clear browser cache and reload
4. Check browser console for JavaScript errors

---

**That's it! Your Staff Management System is ready to use! 🎉**

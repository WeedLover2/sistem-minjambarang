# 🔍 AUDIT REPORT — Sistem Inventaris Sekolah

**Generated:** 2026-08-31  
**Scope:** Full codebase audit (Controllers, Models, Views, Core, Database)  
**Status:** ⚠️ **ISSUES FOUND** — Flagged for review before fixes

---

## 📊 Audit Summary

| Category | Count | Severity |
|----------|-------|----------|
| **Critical Bugs** | 1 | 🔴 |
| **Major Bugs** | 2 | 🟠 |
| **Medium Issues** | 4 | 🟡 |
| **Minor/UX Issues** | 3 | 🟢 |
| **Total Issues** | 10 | — |

**Syntax Status:** ✅ All files pass PHP linting (no syntax errors)

---

## 🔴 CRITICAL BUGS (Must fix before production)

### 1. **CRITICAL: Race Condition in Stock Decrease**
**File:** [app/Models/Item.php](app/Models/Item.php#L54-L62)  
**Severity:** 🔴 Critical  
**Issue:**
```php
public function decreaseStock(int $itemId, int $qty): bool
{
    $stmt = $this->db->prepare(
        'UPDATE items
         SET available_stock = available_stock - :qty
           WHERE item_id = :id AND available_stock >= :required_qty'
    );
    $stmt->execute(['qty' => $qty, 'id' => $itemId, 'required_qty' => $qty]);
    return $stmt->rowCount() > 0;
}
```

**Problem:** The check `available_stock >= :required_qty` is NOT atomic with the UPDATE. Multiple concurrent approval requests can both pass the check and then both decrement stock, resulting in **negative available_stock**. This violates inventory integrity.

**Impact:** Two admins approving the same item simultaneously could allow overborrowing.

**Recommended Fix:** Use transaction with SELECT...FOR UPDATE or implement pessimistic locking.

---

## 🟠 MAJOR BUGS

### 2. **MAJOR: Missing `location` Column in Schema**
**Files:** 
- [app/database/schema.sql](app/database/schema.sql)
- [app/Models/Item.php](app/Models/Item.php#L22)
- [app/Controllers/Admin/InventoryController.php](app/Controllers/Admin/InventoryController.php#L43-L46)
- [app/Views/admin/inventory-create.php](app/Views/admin/inventory-create.php)

**Severity:** 🟠 Major  

**Issue:** 
The `items` table schema does NOT include a `location` column, but:
1. `Item::allWithCategory()` selects `i.location AS item_location` (line 22)
2. `InventoryController::store()` tries to insert `location` field (line 43)
3. `InventoryController::update()` tries to update `location` field  
4. Views display location data from items

**Error:** When creating or updating items, MySQL will throw:
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'location' in 'field list'
```

**Recommended Fix:** Add `location` column to schema or remove location handling from code.

---

### 3. **MAJOR: No Validation on Category/Jurusan Deletion**
**Files:**
- [app/Controllers/Admin/InventoryController.php](app/Controllers/Admin/InventoryController.php#L117-L131)

**Severity:** 🟠 Major  

**Issue:**
The `deleteCategory()` and `deleteJurusan()` methods delete master records without checking for dependent items:

```php
public function deleteCategory(): void
{
    $id = (int) $this->input('category_id');
    if ($id > 0) {
        $this->categoryModel->delete($id);  // No FK check!
    }
    $this->redirect('/admin/inventory/master');
}
```

**Problem:** Foreign keys `fk_items_category` and `fk_items_jurusan` should prevent deletion if items exist, BUT if the constraint allows cascading deletes or if it's disabled, items will be orphaned or deleted unexpectedly.

**Impact:** Deleting a jurusan (e.g., "RPL") could silently delete all associated items or leave orphaned data.

**Recommended Fix:** 
- Add validation to check for dependent items before deletion
- Reject deletion if dependencies exist with user-friendly message

---

## 🟡 MEDIUM ISSUES

### 4. **MEDIUM: Password Field Missing from User Update**
**File:** [app/Controllers/Admin/UserController.php](app/Controllers/Admin/UserController.php#L56-L69)

**Severity:** 🟡 Medium  

**Issue:**
```php
public function update(): void
{
    $id = (int) $this->input('user_id');
    $this->userModel->update($id, [
        'full_name'       => $this->input('full_name'),
        'role'            => $this->input('role'),
        'identity_number' => $this->input('identity_number'),
        // NO PASSWORD UPDATE!
    ]);
    $this->redirect('/admin/users');
}
```

**Problem:** Admin cannot update a user's password via the edit form. If a user forgets their password or needs a reset, there's no admin interface to reset it.

**Impact:** Admins must use database manipulation to reset user passwords (security/usability issue).

**Recommended Fix:** Add optional password field to user edit form and handle password reset logic.

---

### 5. **MEDIUM: No Validation on expected_return_date**
**File:** [app/Views/guru/borrow-form.php](app/Views/guru/borrow-form.php#L13)  
**File:** [app/Views/siswa/borrow-form.php](app/Views/siswa/borrow-form.php) (assumed same)

**Severity:** 🟡 Medium  

**Issue:**
```html
<input id="expected_return_date" name="expected_return_date" type="date" required>
```

**Problem:** No server-side or client-side validation ensures the date is in the future. A user could set return date to yesterday when borrowing.

**Impact:** Borrowed items could show as immediately overdue, breaking rental period logic.

**Recommended Fix:** Add PHP validation: `expected_return_date > today()` and optionally add HTML5 `min` attribute.

---

### 6. **MEDIUM: No Error Handling in Model::create()**
**File:** [app/Models/Model.php](app/Models/Model.php#L32-L39)

**Severity:** 🟡 Medium  

**Issue:**
```php
public function create(array $data): string
{
    $columns      = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));

    $stmt = $this->db->prepare(
        "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)"
    );
    $stmt->execute($data);  // No try-catch!
    return $this->db->lastInsertId();
}
```

**Problem:** If a required column is missing or has invalid data, `execute()` throws `PDOException` which is NOT caught. The application crashes with a generic error instead of a user-friendly message.

**Impact:** Admins see raw database errors instead of validation feedback.

**Recommended Fix:** Add try-catch or input validation before calling `create()`.

---

### 7. **MEDIUM: No Upper Bound on Fine Per Day**
**File:** [app/Controllers/Admin/OverdueController.php](app/Controllers/Admin/OverdueController.php#L19-L22)

**Severity:** 🟡 Medium  

**Issue:**
```php
public function updateFine(): void
{
    $finePerDay = max(0, (int) $this->input('fine_per_day', 0));  // Only min, no max!
    $this->settingModel->set('fine_per_day', (string) $finePerDay);
    $this->redirect('/admin/overdue');
}
```

**Problem:** An admin can set `fine_per_day` to any arbitrarily large number (e.g., 999999999). No business logic upper bound.

**Impact:** Admin could accidentally or maliciously set unreasonable fines.

**Recommended Fix:** Add `min()` and `max()` bounds or validate against a reasonable range.

---

## 🟢 MINOR / UX ISSUES

### 8. **MINOR: Duplicate Variable Assignment in ApprovalController**
**File:** [app/Controllers/Guru/ApprovalController.php](app/Controllers/Guru/ApprovalController.php#L21-L23)  
**File:** [app/Controllers/Siswa/ApprovalController.php](app/Controllers/Siswa/ApprovalController.php#L21-L23)

**Severity:** 🟢 Minor  

**Issue:**
```php
public function index(): void
{
    $borrowings = $this->borrowingModel->findForUserMonitor($_SESSION['user_id']);
    
    $this->view('guru/my-approvals', [
        'requests' => $borrowings,   // ← Same data
        'borrowings' => $borrowings, // ← Passed twice!
    ]);
}
```

**Problem:** Same data passed to view with two different keys (`requests` and `borrowings`). Only one is needed.

**Impact:** View can use either variable; minimal functional impact but adds confusion.

**Recommended Fix:** Use one consistent variable name (`borrowings` or `requests`).

---

### 9. **MINOR: No Confirmation Dialog for Item Deletion**
**File:** [app/Views/admin/inventory.php](app/Views/admin/inventory.php)

**Severity:** 🟢 Minor  

**Issue:**
The stock toggle button has no `data-confirm` attribute, but other destructive actions do. If an item delete route exists, it should have confirmation.

**Impact:** Accidental item deletion possible with single click.

**Recommended Fix:** Add `onsubmit="return confirm(...)"` to any item delete forms.

---

### 10. **MINOR: Plaintext Password in .env**
**File:** [app/.env](app/.env)

**Severity:** 🟢 Minor (environment concern, not code bug)  

**Issue:**
```env
DB_PASS=a_strong_password
```

Database password is stored in plaintext in `.env` file, which is committed to Git.

**Impact:** If repository is public or accessible, database credentials are exposed.

**Recommended Fix:**
- Add `.env` to `.gitignore`
- Use environment variables or `.env.example` template
- Consider using stronger auth (SSH keys, managed credentials)

---

## ✅ PASSED CHECKS

| Check | Result |
|-------|--------|
| PHP Syntax (Controllers) | ✅ No errors |
| PHP Syntax (Models) | ✅ No errors |
| PHP Syntax (Views) | ✅ No errors |
| PHP Syntax (Core) | ✅ No errors |
| PHP Syntax (Middleware) | ✅ No errors |
| SQL Prepared Statements | ✅ Using parameters (no injection risk) |
| Session Authentication | ✅ AuthGuard middleware in place |
| Role-Based Access | ✅ RoleGuard middleware enforced |
| HTML Escaping | ✅ `e()` helper used consistently |
| Route Registration | ✅ All routes defined in web.php |

---

## 📋 PRIORITY FIXES (Recommended Order)

1. **CRITICAL (URGENT):** Fix race condition in `Item::decreaseStock()` — use transaction with locking
2. **CRITICAL (URGENT):** Add `location` column to schema OR remove location from code
3. **HIGH:** Add deletion validation for categories/jurusan
4. **HIGH:** Add password update field in user edit form
5. **MEDIUM:** Add `expected_return_date` future-date validation
6. **MEDIUM:** Add error handling in `Model::create()`
7. **LOW:** Add upper bound on fine-per-day
8. **LOW:** Consolidate duplicate variables in ApprovalController
9. **LOW:** Add `.env` to gitignore and use env template

---

## 📝 NEXT STEPS

**Do NOT make changes yet** until bugs are prioritized and fix strategy is confirmed.

Suggest:
1. ✅ Review each flagged issue
2. ✅ Decide on fix approach for each
3. ✅ Implement fixes one at a time
4. ✅ Re-run audit after fixes
5. ✅ Test end-to-end in browser

---

**Audit Complete**  
For questions on any finding, review the referenced file paths and line numbers.

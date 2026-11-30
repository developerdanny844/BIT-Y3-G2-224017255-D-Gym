# D Gym - Test Plan

## Happy Path Tests
1. **User Registration:** Go to Register page, fill valid info. Expect: Redirect to Login with green success message. User saved in DB.
2. **User Login:** Go to Login page, use valid credentials. Expect: Redirect to Customer Dashboard.
3. **Admin Login:** Use `danielnsengiyumva35@gmail.com` / `Daniel@123`. Expect: Redirect to Admin Dashboard.
4. **Admin Add Trainer:** In Admin, add a trainer with a photo. Expect: Trainer appears in list and on public Trainers page.
5. **Admin Add Class:** Add a class, select a trainer. Expect: Class appears in list and on public Classes page.
6. **Book a Class:** Login as Customer, go to Classes, click Book Now. Expect: Green success, seat count decreases by 1.
7. **Cancel Booking:** Go to Customer Dashboard, click Cancel. Expect: Booking removed, seat count increases by 1.
8. **Send Message:** Go to Contact page, send a message. Expect: Green success. Admin sees it in Inbox.
9. **Live Search (Async):** Type "Yoga" in the Classes search bar. Expect: Fetch API calls JSON, cards update without page reload.
10. **Logout:** Click Logout. Expect: Session destroyed, redirected to Home.

## Failure Path Tests
11. **Invalid Login:** Try wrong password. Expect: Red error "Incorrect password".
12. **Invalid Registration:** Try registering with existing email. Expect: Red error "Email already registered".
13. **CSRF Attack:** Remove the CSRF hidden input from the form via developer tools, submit. Expect: Page dies with "CSRF token validation failed".
14. **Admin Access:** Login as Customer, try to visit `admin.php` directly in URL. Expect: Redirected to Customer Dashboard.
15. **Delete Constraint:** Try to delete a Trainer assigned to a Class. Expect: Red error "Cannot delete: Trainer is assigned to a class".

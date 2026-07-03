# Video Demo Script (2-3 Minutes)

**[0:00 - 0:20] Introduction & Login**
"Hi, I'm [Your Name]. Today I'm demonstrating my PHP AJAX Inventory and Order Management System. 
Let's start by logging in. The authentication system uses secure PDO prepared statements, password hashing, and CSRF tokens to prevent cross-site request forgery. Everything is built with Core PHP."
*(Action: Type in admin@example.com / password123 and click Login)*

**[0:20 - 0:45] Dashboard & UI**
"Once logged in, we land on the dashboard. This gives us a quick overview of our business metrics—total products, orders, revenue, and recent transactions. The UI is built using Bootstrap 5 for a clean, responsive, and professional look, supplemented with SweetAlert2 for notifications."
*(Action: Hover over a few cards and scroll to show the recent transactions table)*

**[0:45 - 1:15] Products CRUD & AJAX**
"Let's move to the Products module. A core requirement was to make this a single-page experience using AJAX. 
If I want to add a product, I click 'Add Product'. Notice how the modal appears instantly."
*(Action: Quickly add a dummy product, upload an image, and save)*
"When I click save, the data and image are sent via a jQuery AJAX request. The table updates dynamically without a full page refresh. We can also edit or delete products instantly, and the system handles pagination and search completely asynchronously."
*(Action: Search for the product you just added, then clear the search)*

**[1:15 - 1:50] Order Creation**
"Now, let's create an order. I'll select a customer from the dropdown, which was populated via AJAX."
*(Action: Select a customer)*
"I can dynamically add products to this order. The system automatically fetches the price, checks available stock, and calculates the line total, subtotal, 10% tax, and grand total in real-time."
*(Action: Add two products, change quantities, show the total updating)*
"When I click 'Create Order', it saves the order and order items in a database transaction, updates the product stock, and redirects us to the secure checkout page."

**[1:50 - 2:30] PayPal Integration & Database**
"Here is the Checkout page. I've integrated the PayPal REST API v2 using PHP cURL—avoiding outdated SDKs. 
When I click the PayPal button, it talks to the PayPal Sandbox."
*(Action: Click PayPal, login with sandbox buyer, approve payment)*
"The payment is captured securely on the server-side, and the transaction details are stored in our `payments` table. 
Upon success, we are redirected to a printable invoice."
*(Action: Show the invoice page with the 'PAID' badge and Transaction ID)*
"Finally, if we look at the codebase, you'll see a clean MVC-like structure with separated configs, includes, AJAX handlers, and API endpoints, demonstrating solid, production-ready PHP architecture. Thank you."

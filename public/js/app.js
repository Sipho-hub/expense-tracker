
async function login(){
// Defines an asynchronous function called login.
// async allows the use of await inside the function.
// This function is usually called when the user clicks a Login button.


    await fetch("../api/auth/login.php",{
// Sends an HTTP request to your PHP login API.
// fetch() is used to communicate with the backend.
// await pauses execution until the request finishes.  



        method:"POST",
// Uses the POST method.
// POST is used because:
// Sensitive data (password) is being sent
// Data should not appear in the URL


        body:JSON.stringify({email:email.value,password:password.value})
// Converts JavaScript data into JSON format.

// Sends:

// email.value → value from email input field

// password.value → value from password input field

// This matches what your PHP code reads using:



    });
    location.href="dashboard.html";

    // Redirects the browser to dashboard.html.

// Happens after the login request finishes.

// ⚠️ Important note:

// This redirects even if login fails

// In real apps, you should check the response first.
}

async function addExpense(){
    // Defines an async function to add an expense.

// Called when the user submits an Add Expense form.

    await fetch("../api/expenses/add.php",{
        // Sends a request to the backend API that handles expense creation.
        method:"POST",
        //Uses POST because new data is being created.
        body:JSON.stringify({
            // Converts expense data into JSON format.
            title:title.value,
            // Expense title from input field.
            amount:amount.value,
            // Expense amount entered by the user.
            category:category.value,
            // Expense category (e.g. Food, Transport).
            expense_date:date.value
            // Date of the expense.
            // Matches column name expected by backend.
        })
    });
    load();
}

async function load(){
    const res = await fetch("../api/expenses/list.php");
    const data = await res.json();
    list.innerHTML = data.map(e=>`<li>${e.title} - R${e.amount}</li>`).join("");
}
load();

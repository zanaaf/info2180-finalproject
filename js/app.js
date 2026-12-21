/*File: js/app.js
 * Purpose: Powers the "no page refresh" requirement.
 *   - loadPage(): fetches HTML from api/ and puts it in #main
 *   - click handler: nav links, contact buttons, logout
 *   - submit handler: sends any form with data-ajax using fetch and shows the success or error message
 */

jQuery().ready(function() {
    loadPage("login");
})

/* Page Handling */

function loadPage(page) {
    var sidebar = jQuery("#navigation-container");
    var login = jQuery("#login-view");
    var app = jQuery("#app-view")
    
    if (page == "login") {
        sidebar.hide();
        app.hide();
        login.show();
    }
    else {
        login.hide();

        fetch("api/" + page, {method: "get"}).then(response => response.json()).then(json => {
            if (json["success"] != null && json["success"]) {
                app.show();
                sidebar.show();
                if (json["html"] != null) {
                    app.html(json["html"]);
                }
            }
            else {
                loadPage("login");
            }
        })
    }
}

/* Login Page */

function onSubmit_Login(event) {
    event.preventDefault();

    var loginMessage = document.querySelector("#login-message");

    var form = new FormData(event.target);
    fetch(event.target.action, {method:"post", body:form}).then(response => response.json()).then(json => {
        loginMessage.textContent = ""

        if (json["message"] != null) {
            loginMessage.textContent = json["message"]
        }

        if (json["success"] != null) {
            loadPage(json["success"] ? "dashboard.php" : "login");
            if (json["success"]) {
                event.target.reset();
            }
        }
    }).catch(function(response) {
        alert("Issue with accessing login details.")
    });
}
function onClick_Logout(event) {
    fetch("api/logout.php");
    loadPage("login");
}

/* Dashboard */
function onClick_dashboard_filter(event) {
    var recordsQuery = jQuery("#dashboard-table tr");
    recordsQuery.hide();
    var allRecords = recordsQuery.get();

    var filterBy = event.target.textContent.toLowerCase();
    allRecords.forEach(r => {
        var record = jQuery(r);
        if (record.find("th").length != 0) {
            record.show();
            return;
        }

        var type = record.find(".dashboard-contact-type").length == 0 ? "" : record.find(".dashboard-contact-type")[0].textContent
        var assigned = record.find(".dashboard-contact-assigned").length == 0 ? false : record.find(".dashboard-contact-assigned")[0].textContent == "1"

        switch (filterBy) {
            case "all":
                record.show();
            break;

            case "sales lead":
                if (type.toLowerCase() == "sales lead") {
                    record.show();
                }
            break;

            case "support":
                if (type.toLowerCase() == "support") {
                    record.show();
                }
            break;

            case "assigned to me":
                if (assigned) {
                    record.show();
                }
            break;
        }
    })
}

/*for adding a new contact */
function onSubmit_NewContact(event) {
    event.preventDefault();
    fetch(event.target.action, {method:"post", body:new FormData(event.target)}).then(r=> r.json()).then(json=> {
        var message= document.querySelector("#new-contact-message");
        message.hidden= false;
        message.textContent= json.message;
        if (json.success) event.target.reset();
    });
}

/*for viewing a contact from the dashboard*/
jQuery(document).on("click", ".dashboard-view-contact, .dashboard-contact-name", function() {
    loadPage("contact.php?id="+jQuery(this).closest("tr").find(".dashboard-contact-id").text());
});

function onClick_contact_assignToMe(event) {
    var id = event.target.dataset.id;
    if (id == null) {
        return;
    }

    var query = new FormData();
    query.append("action", "assign");
    query.append("id", id);

    fetch("api/contact_controls.php", {method:"post", body: query});
    loadPage("contact.php?id=" + id);
}
function onClick_contact_switchRole(event) {
    var id = event.target.dataset.id;
    if (id == null) {
        return;
    }

    var query = new FormData();
    query.append("action", "switch-role");
    query.append("id", id);

    fetch("api/contact_controls.php", {method:"post", body: query});
    loadPage("contact.php?id=" + id);
}

/* for submitting a new user */
function onSubmit_NewUser(event){
    event.preventDefault();
    var form= event.target;
    var message= document.querySelector("#new-user-message");
    form.querySelectorAll(".field-error").forEach(s => s.textContent = "")
    fetch(form.action,{method: "post", body:new FormData(form)}).then(r => r.json()).then(json => {
        message.hidden= false;
        message.className= "form-message " + (json.success ? "success" : "error");
        message.textContent= json.message || "";
        for (var name in (json.errors || {})) {
            form.elements[name].parentElement.querySelector(".field-error").textContent = json.errors[name];}
        if (json.success) form.reset();
    });}

/* for adding a new note on contact page*/
jQuery(document).on("submit", "#note-form", function(event){
    event.preventDefault();
    var form = event.target;
    fetch(form.action, {method: "post", body: new FormData(form)}).then(r=>r.json()).then(json=>{
        if (json.success){
            loadPage("contact.php?id="+form.elements["contact_id"].value);}
        else{
            var message= document.querySelector("#note-message");
            message.hidden= false;
            message.className= "form-message error";
            message.textContent= json.message;}
    });
});
<script>
  // Toggle Create Item Form
  document.getElementById("btnCreateItem").addEventListener("click", () => {
      const itemForm = document.getElementById("createItemForm");
      const itemTable = document.getElementById("recentItemsWindow");

      itemForm.style.display = itemForm.style.display === "block" ? "none" : "block";
      itemTable.style.display = itemTable.style.display === "block" ? "none" : "block";
  });

  // Submit Create Item Form
  document.getElementById("itemForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      let formData = new FormData(this);

      let response = await fetch("dbf/admin_add_item.php", {
          method: "POST",
          body: formData
      });

      let result = await response.json();

      if (result.status === "success") {
          alert("Item added!");
          this.reset();
          loadRecentItems();
      } else {
          alert(result.message);
      }
  });

  // Load Last 10 Items
  async function loadRecentItems() {
      let response = await fetch("dbf/admin_fetch_recent_items.php");
      let data = await response.json();

      let tbody = document.getElementById("recentItemsList");
      tbody.innerHTML = "";

      data.forEach(item => {
          tbody.innerHTML += `
          <tr>
              <td><img src="../../assets/${item.image_url}" alt=""></td>
              <td>${item.name}</td>
              <td>₦${item.price}</td>
              <td>${item.place_name}</td>
              <td>${item.location}</td>
              <td>${item.category}</td>
              <td>${item.created_at}</td>
          </tr>`;
      });

      document.getElementById("recentItemsWindow").classList.remove("hidden");
  }

  loadRecentItems();

  //manage reservation js code
  const panel = document.getElementById("reservationWindow");

document.getElementById("btnManageReservations").addEventListener("click", function () {
    if (!panel.classList.contains("open")) {
        // OPEN PANEL
        loadReservations();
        panel.style.display = "block";

        // Small delay so CSS transition triggers
        setTimeout(() => {
            panel.classList.add("open");
            panel.style.maxHeight = panel.scrollHeight + "px";
        }, 10);

    } else {
        // CLOSE PANEL
        panel.classList.remove("open");
        panel.style.maxHeight = "0";

        // After animation finishes, hide from layout
        setTimeout(() => {
            panel.style.display = "none";
        }, 500);
    }
});


// Load reservations via AJAX
function loadReservations() {
    fetch("dbf/fetch_reservations.php")
        .then(res => res.text())
        .then(data => {
            document.getElementById("reservationTableBody").innerHTML = data;
            attachActionButtons();
        });
}

function attachActionButtons() {
    document.querySelectorAll(".acceptBtn").forEach(btn => {
        btn.onclick = () => updateReservation(btn.dataset.id, "Accepted");
    });

    document.querySelectorAll(".rejectBtn").forEach(btn => {
        btn.onclick = () => updateReservation(btn.dataset.id, "Rejected");
    });
}

function updateReservation(id, status) {
    let formData = new FormData();
    formData.append("id", id);
    formData.append("status", status);

    fetch("dbf/update_reservation.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        loadReservations(); // Refresh table
        refreshCSRF();
    });
}

//-------------------------------------------------
// manage orders dashboard js code 
document.getElementById("btnManageOrders").addEventListener("click", function() {
    const panel = document.getElementById("ordersWindow");

    if (!panel.classList.contains("open")) {
        panel.classList.add("open");

        // Smooth expand
        panel.style.maxHeight = panel.scrollHeight + "px";

        loadOrders();
    } else {
        panel.style.maxHeight = "0";
        setTimeout(() => panel.classList.remove("open"), 400);
    }
});

function loadOrders() {
    fetch("dbf/fetch_orders.php")
    .then(res => res.json())
    .then(data => displayOrders(data));
}

function displayOrders(orders) {
    let box = document.getElementById("ordersContent");

    if (orders.length === 0) {
        box.innerHTML = "<div style='text-align:center; padding:20px;'>No orders found.</div>";
        return;
    }

    let html = `
        <div class="table-responsive">
          <table class="orders-table">
            <tr>
              <th>#</th>
              <th>Item</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Qty</th>
              <th>Total</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
    `;

    orders.forEach(o => {
        html += `
            <tr>
              <td>${o.id}</td>
              <td>${o.item_name}</td>
              <td>${o.full_name}</td>
              <td>${o.phone}</td>
              <td>${o.quantity}</td>
              <td>₦${o.total_price}</td>
              <td>${o.status ?? "pending"}</td>
              <td>
                <button class="order-btn btn-accept" onclick="updateOrder(${o.id}, 'accept')">Accept</button>
                <button class="order-btn btn-reject" onclick="updateOrder(${o.id}, 'reject')">Reject</button>
              </td>
            </tr>
        `;
    });

    html += "</table></div>";

    box.innerHTML = html;
}

function updateOrder(id, action) {
    fetch("dbf/order_action.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "id=" + id + "&action=" + action
    })
    .then(res => res.json())
    .then(data => {
        alert(data.msg);
        loadOrders();
    });
}

//----------------------------------------
// mad ass code for users button on dahsboard

document.getElementById("btnManageUsers").addEventListener("click", function () {
    const panel = document.getElementById("usersWindow");

    if (!panel.classList.contains("open")) {
        panel.classList.add("open");
        panel.style.maxHeight = panel.scrollHeight + "px";
        loadUsers();
    } else {
        panel.style.maxHeight = "0";
        setTimeout(() => panel.classList.remove("open"), 400);
    }
});

function loadUsers() {
    fetch("dbf/fetch_users.php")
    .then(res => res.json())
    .then(data => displayUsers(data));
}

function displayUsers(users) {
    let box = document.getElementById("usersContent");

    if (users.length === 0) {
        box.innerHTML = "<div style='text-align:center;padding:20px;'>No users found.</div>";
        return;
    }

    let html = `
        <table class="users-table">
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Joined</th>
            </tr>
    `;

    users.forEach(u => {
        html += `
            <tr onclick="toggleActivity(this, '${u.phone_number}')">
                <td>${u.id}</td>
                <td>${u.full_name}</td>
                <td>${u.phone_number}</td>
                <td>${u.location}</td>
                <td>${u.created_at}</td>
            </tr>

            <tr>
                <td colspan="5">
                    <div class="activity-panel" id="activity-${u.phone_number}">
                        <div style="padding:10px;">Loading...</div>
                    </div>
                </td>
            </tr>
        `;
    });

    html += `</table>`;
    box.innerHTML = html;
}

function toggleActivity(row, phone) {
    const panel = document.getElementById("activity-" + phone);

    if (!panel.classList.contains("open")) {
        panel.classList.add("open");
        panel.style.maxHeight = panel.scrollHeight + "px";

        loadUserActivity(phone);
    } else {
        panel.style.maxHeight = "0";
        setTimeout(() => panel.classList.remove("open"), 400);
    }
}

function loadUserActivity(phone) {
    fetch("dbf/fetch_user_activity.php?phone=" + phone)
    .then(res => res.json())
    .then(data => renderActivity(phone, data));
}

function renderActivity(phone, activity) {
    const panel = document.getElementById("activity-" + phone);

    if (activity.length === 0) {
        panel.innerHTML = "<div style='padding:10px;'>No recent activity.</div>";
        return;
    }

    let html = `
        <table class="activity-table">
            <tr>
                <th>Type</th>
                <th>ID</th>
                <th>Item</th>
                <th>Date</th>
            </tr>
    `;

    activity.forEach(a => {
        html += `
            <tr>
                <td>${a.type}</td>
                <td>${a.id}</td>
                <td>${a.item_id}</td>
                <td>${a.created_at}</td>
            </tr>
        `;
    });

    html += "</table>";

    panel.innerHTML = html;
}
</script>
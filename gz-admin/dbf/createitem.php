<!-- RECENT ITEMS TABLE -->
      <div id="recentItemsWindow" class="recent-items hidden">
          <h3>Last 10 Items Added</h3>

          <div class="table-responsive">
              <table class="items-table">
                  <thead>
                      <tr>
                          <th>Image</th>
                          <th>Name</th>
                          <th>Price</th>
                          <th>Place</th>
                          <th>Location</th>
                          <th>Category</th>
                          <th>Date</th>
                      </tr>
                  </thead>
                  <tbody id="recentItemsList"></tbody>
              </table>
          </div>
      </div>
                <!-- CREATE ITEM FORM -->
      <div id="createItemForm" class="slide-form">
          <h3 style="text-align: center;">Add New Item</h3>

          <form id="itemForm" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
              <input type="text" name="website" style="display:none">

              <label>Item Name</label>
              <input type="text" name="name" placeholder="Enter item name" required>

              <label>Description</label>
              <textarea name="description" placeholder="Enter description"></textarea>

              <label>Price (₦)</label>
              <input type="number" step="0.01" name="price" placeholder="0.00" required>

              <label>Image</label>
              <input type="file" name="image" accept="image/*" required>

              <label>Place Name</label>
              <input type="text" name="place_name" placeholder="Restaurant / Shop name" required>

              <label>Location</label>
              <input type="text" name="location" placeholder="Area / City" required>

              <label>Category</label>
              <select name="category" required>
                  <option value="">Select Category</option>
                  <option value="Food">Food</option>
                  <option value="Groceries">Groceries</option>
                  <option value="fish & meat">Services</option>
              </select>

              <button type="submit" class="submit-btn">Save Item</button>
          </form>
      </div>
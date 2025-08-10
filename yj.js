
document.addEventListener("DOMContentLoaded", function() {
    const menuItems = document.querySelectorAll(".menu-item");
  
    menuItems.forEach(item => {
      item.addEventListener("click", function() {
        const category = item.getAttribute("data-category");
  
        // Hide all category contents
        document.querySelectorAll(".category-content").forEach(content => {
          content.classList.remove("active");
        });
  
        // Deactivate all menu items
        menuItems.forEach(menuItem => {
          menuItem.classList.remove("active");
        });
  
        // Activate the clicked menu item
        item.classList.add("active");
  
        // Display the corresponding category content
        document.getElementById(`${category}-content`).classList.add("active");
      });
    });
  });
  
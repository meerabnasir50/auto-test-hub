document.addEventListener('DOMContentLoaded', function () {
    // JavaScript code for responsive navigation
    const menuToggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('menu');
  
    // Toggle the menu on button click
    menuToggle.addEventListener('click', function () {
      menu.classList.toggle('show');
    });
  
    // Close the menu when a menu item is clicked
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(function (item) {
      item.addEventListener('click', function () {
        menu.classList.remove('show');
      });
    });
  });
  document.querySelectorAll('.start-now-button').forEach(button => {
    button.addEventListener('click', () => {
        alert('Start Now button clicked');
    });
  });
  //when click on get started button redirect to sigup page
  document.addEventListener('DOMContentLoaded', function () {
    var getStartedButton = document.getElementById('getStartedButton');
  
    getStartedButton.addEventListener('click', function () {
        // Adjust the URL based on the actual path to signup.php
        window.location.href = 'signup.php';
    });
});


  
  
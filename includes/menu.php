<nav class="sidebar" id="sidebar">
    <h2>Admin Panel</h2>
    <ul class="menu">
        <li><a href="dashboard.php"
                class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="product_master.php"
                class="<?= basename($_SERVER['PHP_SELF']) == 'product_master.php' ? 'active' : '' ?>">Product Master</a>
        </li>
        <li><a href="location_master.php"
                class="<?= basename($_SERVER['PHP_SELF']) == 'location_master.php' ? 'active' : '' ?>">Location
                Master</a>
        </li>
         <li><a href="price_list.php"
                class="<?= basename($_SERVER['PHP_SELF']) == 'price_list.php' ? 'active' : '' ?>">Price
                Master</a>
        </li>
        
         <li><a href="practice.php"
                class="<?= basename($_SERVER['PHP_SELF']) == 'practice.php' ? 'active' : '' ?>">Practice</a>
        </li>


</nav>

<script>
    function showPage(page, event) {
        event.preventDefault();
        // hide all
        document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
        // show selected
        document.getElementById('page-' + page).style.display = 'block';
        // update title
        document.getElementById('page-title').textContent =
            page.charAt(0).toUpperCase() + page.slice(1).replace('-', ' ');
        // set active menu
        document.querySelectorAll('.menu a').forEach(a => a.classList.remove('active'));
        event.currentTarget.classList.add('active');
    }

    window.onload = function () {
        document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
        document.getElementById('page-dashboard').style.display = 'block';
        // reset active menu
        document.querySelectorAll('.menu a').forEach(a => a.classList.remove('active'));
        document.querySelector('.menu a[href="dashboard.php"]').classList.add('active');
        document.getElementById('page-title').textContent = "Dashboard";
    }
</script>
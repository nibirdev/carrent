<!-- Sidebar -->
<aside id="sidebar">
    <div class="sidebar-title">
        <div class="sidebar-brand">
            <span class="material-icons-outlined">shopping_cart</span> STORE
        </div>
        <span class="material-icons-outlined" onclick="closeSidebar()">close</span>
    </div>

    <ul class="sidebar-list">
        <li class="sidebar-list-item">
            <a href="{{ route('agent.dashboard') }}">
                <span class="material-icons-outlined">dashboard</span> Dashboard
            </a>
        </li>
        <li class="sidebar-list-item">
            <a href="{{ route('allCar') }}">
                <span class="material-icons-outlined">directions_car</span> All Cars
            </a>
        </li>
        <li class="sidebar-list-item">
            <a href="{{ route('agent.addCar') }}">
                <span class="material-icons-outlined">add</span> Add Cars
            </a>
        </li>
        <li class="sidebar-list-item">
            <a href="{{ route('agent.chat') }}">
                <span class="material-icons-outlined">groups</span> Chats
            </a>
        </li>


        <li class="sidebar-list-item">
            <a href="{{ route('agent.settings') }}">
                <span class="material-icons-outlined">settings</span> Settings
            </a>
        </li>
        <li class="sidebar-list-item">
            <a href="{{ route('agent.logout') }}" target="_blank">
                <span class="material-icons-outlined">logout</span> Logout
            </a>
        </li>
    </ul>
</aside>
<!-- End Sidebar -->

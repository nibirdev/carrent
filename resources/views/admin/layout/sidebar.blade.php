<aside>

    <div class="top">
        <div class="logo">
            <h2>Rent A <span class="danger">Car</span> </h2>
        </div>
        <div class="close" id="close_btn">
            <span class="material-symbols-sharp">
                close
            </span>
        </div>
    </div>
    <!-- end top -->
    <div class="sidebar">

        <a href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-sharp">grid_view </span>
            <h3>Dashbord</h3>
        </a>
        <a href="{{ route('admin.rentals') }}" class="active">
            <span class="material-symbols-sharp">person_outline </span>
            <h3>All Rentals</h3>
        </a>
        <a href="{{ route('admin.chat') }}">
            <span class="material-symbols-sharp">insights </span>
            <h3>Chats</h3>
        </a>
        <a href="#">
            <span class="material-symbols-sharp">mail_outline </span>
            <h3>Messages</h3>
            <span class="msg_count">14</span>
        </a>
        <a href="{{ route('admin.agents') }}">
            <span class="material-symbols-sharp">receipt_long </span>
            <h3>All Agents</h3>
        </a>
        <a href="{{ route('admin.agents.applications') }}">
            <span class="material-symbols-sharp">report_gmailerrorred </span>
            <h3>Agent Registration</h3>
        </a>
        <a href="{{ route('Admin.settings') }}">
            <span class="material-symbols-sharp">settings </span>
            <h3>settings</h3>
        </a>

        <a href="{{ route('admin.logout') }}">
            <span class="material-symbols-sharp">logout </span>
            <h3>logout</h3>
        </a>



    </div>

</aside>

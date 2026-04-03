<style>
    .custom-sidebar {
        width: 250px;
        height: 100vh;
        background-color: #ffffff;
        /* white */
        color: #333333;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        overflow-y: auto;
        border-right: 1px solid #e5e7eb;
    }

    .sidebar-header {
        height: 64px;
        /* matches navigation bar height */
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        /* light grey */
        font-size: 1.25rem;
        font-weight: bold;
        color: #111111;
        letter-spacing: 1px;
        border-bottom: 1px solid #e5e7eb;
    }

    .sidebar-menu {
        padding: 15px 10px;
        list-style: none;
        margin: 0;
    }

    .sidebar-item {
        margin-bottom: 5px;
    }

    .sidebar-link,
    .sidebar-btn {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 10px 15px;
        color: #4b5563;
        text-decoration: none;
        background: none;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.95rem;
        transition: background-color 0.2s;
        text-align: left;
    }

    .sidebar-link:hover,
    .sidebar-btn:hover {
        background-color: #f3f4f6;
        /* hover grey */
        color: #111111;
    }

    .sidebar-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #6b7280;
        font-weight: bold;
        margin: 20px 0 10px 15px;
        letter-spacing: 0.5px;
    }

    /* Dropdown specific */
    .dropdown-content {
        display: none;
        flex-direction: column;
        background-color: #fafafa;
        padding-left: 20px;
        margin-top: 5px;
        border-radius: 6px;
    }

    .dropdown-content a {
        padding: 8px 15px;
        color: #6b7280;
        text-decoration: none;
        font-size: 0.85rem;
        border-radius: 4px;
        transition: background 0.2s;
        display: block;
    }

    .dropdown-content a:hover {
        background-color: #e5e7eb;
        color: #111111;
    }

    /* Show dropdown when active */
    .show {
        display: flex;
    }

    .arrow {
        margin-left: auto;
        font-size: 0.8rem;
        transition: transform 0.2s;
    }

    .rotate {
        transform: rotate(90deg);
    }
</style>

<aside class="custom-sidebar">
    <div class="sidebar-header">
        {{ strtoupper(auth()->user()->role ?? 'USER') }} PANEL
    </div>

    <ul class="sidebar-menu">
        @php $user = auth()->user(); @endphp

        @if($user->hasPermission('dashboard'))
            <li class="sidebar-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    Dashboard
                </a>
            </li>
        @endif

        <!-- Sales & Leads -->
        @if($user->hasPermission('quotations'))
            <li class="sidebar-item">
                <a href="{{ route('quotations.index') }}" class="sidebar-link">
                    Quotations & Leads
                </a>
            </li>
        @endif

        @if($user->hasPermission('terms'))
            <li class="sidebar-item">
                <a href="{{ route('terms.index') }}" class="sidebar-link">
                    Terms & Conditions Library
                </a>
            </li>
        @endif

        <!-- Finance -->
        @if($user->hasPermission('invoices'))
            <li class="sidebar-item">
                <a href="{{ route('invoices.index') }}" class="sidebar-link">
                    Tax Invoices (GUJ SEC)
                </a>
            </li>
        @endif

        @if($user->hasPermission('deductions'))
            <li class="sidebar-item">
                <button type="button" class="sidebar-btn" onclick="toggleDropdown('deductionMenu', 'deductionArrow')">
                    Employee Deductions
                    <svg id="deductionArrow" class="arrow w-4 h-4 ml-auto" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                <ul id="deductionMenu" class="dropdown-content">
                    <a href="{{ route('deductions.index') }}">All Records</a>
                    <a href="{{ route('deductions.create') }}">Record New Entry</a>
                    <div class="sidebar-title" style="margin: 10px 0 5px 15px; font-size: 0.65rem;">Filter By Type</div>
                    <a href="{{ route('deductions.index', ['type' => 'Uniform']) }}">Uniform</a>
                    <a href="{{ route('deductions.index', ['type' => 'Loan']) }}">Loan</a>
                    <a href="{{ route('deductions.index', ['type' => 'Advance']) }}">Advance</a>
                    <a href="{{ route('deductions.index', ['type' => 'Penalty']) }}">Penalty</a>
                    <a href="{{ route('deductions.index', ['type' => 'Rasan']) }}">Rasan</a>
                </ul>
            </li>
        @endif

        @if($user->hasPermission('payroll'))
            <li class="sidebar-item">
                <a href="{{ route('salary-slips.index') }}" class="sidebar-link">
                    Payroll Processing
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('bonus.index') }}" class="sidebar-link">
                    Bonus Calculation
                </a>
            </li>
        @endif

        <!-- Operations -->
        @if($user->hasPermission('clients'))
            <li class="sidebar-item">
                <a href="{{ route('clients.index') }}" class="sidebar-link">
                    Client & Site Management
                </a>
            </li>
        @endif

        @if($user->hasPermission('employees'))
            <li class="sidebar-item">
                <button type="button" class="sidebar-btn" onclick="toggleDropdown('employeeMenu', 'employeeArrow')">
                    Guard & Employee Management
                    <svg id="employeeArrow" class="arrow w-4 h-4 ml-auto" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                <ul id="employeeMenu" class="dropdown-content">
                    <a href="{{ route('employees.index') }}">Employee List</a>
                    <a href="{{ route('employees.create') }}">Add Employee (Hiring)</a>
                    <a href="{{ route('deployments.index') }}">Deployment / Shift Planning</a>
                    <a href="{{ route('deployments.history') }}">Past Deployments</a>
                </ul>
            </li>
        @endif

        <!-- Settings -->
        @if($user->hasPermission('roles'))
            <li class="sidebar-item">
                <a href="{{ route('roles.index') }}" class="sidebar-link text-indigo-600 font-bold">
                    Role & Permission Management
                </a>
            </li>
        @endif

        @if($user->hasPermission('company_settings'))
            <li class="sidebar-item">
                <a href="{{ route('company-settings.index') }}" class="sidebar-link">
                    Company Settings
                </a>
            </li>
        @endif

    </ul>
</aside>

<script>
    function toggleDropdown(menuId, arrowId) {
        var menu = document.getElementById(menuId);
        var arrow = document.getElementById(arrowId);

        // Toggle the show class on the menu
        menu.classList.toggle('show');

        // Toggle the rotate class on the arrow
        arrow.classList.toggle('rotate');
    }
</script>
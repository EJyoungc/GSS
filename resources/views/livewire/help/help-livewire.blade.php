<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Help & User Guide</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Help</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-info">
                <div class="card-header p-2">
                    <ul class="nav nav-pills">
                        <li class="nav-item"><a class="nav-link @if($activeTab == 'general') active @endif" href="#" wire:click.prevent="setActiveTab('general')">General Workflow</a></li>
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item"><a class="nav-link @if($activeTab == 'admin') active @endif" href="#" wire:click.prevent="setActiveTab('admin')">Admin Guide</a></li>
                        @endif
                        @if(Auth::user()->role == 'staff')
                            <li class="nav-item"><a class="nav-link @if($activeTab == 'staff') active @endif" href="#" wire:click.prevent="setActiveTab('staff')">Staff Guide</a></li>
                        @endif
                        @if(Auth::user()->role == 'normal')
                            <li class="nav-item"><a class="nav-link @if($activeTab == 'normal') active @endif" href="#" wire:click.prevent="setActiveTab('normal')">Normal User Guide</a></li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        {{-- General Workflow Tab --}}
                        <div class="tab-pane @if($activeTab == 'general') active show @endif" id="general_workflow">
                            <h4>Welcome to GrowSync!</h4>
                            <p>This guide will help you navigate and utilize the GrowSync platform. GrowSync is a powerful decision-support and semi-autonomous farming system, designed to help you manage your farms efficiently, automate operations, and gain insights from your data.</p>
                            
                            <h5>1. Logging In</h5>
                            <p>Access the platform using your provided credentials. If you have 2-Factor Authentication enabled, you will need to provide the code from your authenticator app.</p>

                            <h5>2. Dashboard Overview</h5>
                            <p>Upon successful login, you will land on the Advanced Dashboard. This dashboard provides a high-level overview of your farms, active alerts, and automation statuses. It's your central hub for monitoring your operations.</p>
                            
                            <h5>3. Profile & Settings</h5>
                            <p>You can manage your user profile, update your password, and configure two-factor authentication from the user dropdown menu at the top right of the screen.</p>

                            <h5>4. Understanding Navigation</h5>
                            <p>The left-hand sidebar contains the main navigation menu, structured into logical sections. Your access to certain menus will depend on your assigned role.</p>
                        </div>

                        {{-- Admin Guide Tab --}}
                        @if(Auth::user()->role == 'admin')
                            <div class="tab-pane @if($activeTab == 'admin') active show @endif" id="admin_guide">
                                <h4>Adminstrator's Comprehensive Guide to GrowSync</h4>
                                <p>As an Admin, you have full control over the GrowSync platform. This guide covers all functionalities available to you.</p>

                                <h5>1. Dashboard & Analytics</h5>
                                <ul>
                                    <li><strong>Advanced Dashboard:</strong> Your main view, showing KPIs, alerts, and automation status.</li>
                                    <li><strong>Farm Analytics:</strong> Dive deep into per-farm data, charts (moisture, temp, water usage), and trends.</li>
                                    <li><strong>Telemetry History:</strong> Explore raw and aggregated sensor data over time for any device.</li>
                                    <li><strong>Crop Performance:</strong> Compare crop cycles across seasons to identify best practices and optimize yields.</li>
                                    <li><strong>Reports & Exports:</strong> Generate customizable reports (CSV/PDF) on various aspects of your farm data.</li>
                                    <li><strong>Season Comparison:</strong> Analyze and compare performance between different crop cycles and seasons.</li>
                                </ul>

                                <h5>2. Farm Management</h5>
                                <ul>
                                    <li><strong>Farms:</strong> Create, view, edit, and delete farm records. Each farm has location, description, and associated crop types.</li>
                                    <li><strong>Crop Cycles:</strong> Manage specific planting seasons and their lifecycle (planted, expected harvest, actual harvest, status).</li>
                                    <li><strong>Crop Types:</strong> Define and manage the types of crops grown on your farms.</li>
                                    <li><strong>Devices:</strong> Manage all IoT devices connected to your farms, including their status and assigned farm.</li>
                                </ul>

                                <h5>3. Operations & Control (The Semi-Autonomous Engine)</h5>
                                <ul>
                                    <li><strong>Sensor Rules:</strong> Define critical thresholds and optimal ranges for various sensor types (soil moisture, temperature, pH, etc.) specific to crops. These rules drive alerts and automation.</li>
                                    <li><strong>Automation Rules:</strong> Set up "If [Sensor Condition] Then [Actuator Action]" logic. For example: "If soil moisture < 25%, then turn pump ON for 900 seconds."</li>
                                    <li><strong>Actuators:</strong> View and manage all controllable hardware (pumps, valves, sprayers) connected to your devices.</li>
                                    <li><strong>Automation Logs:</strong> Review a detailed history of all automated actions performed by the system, including status and any notes.</li>
                                    <li><strong>Manual Control:</strong> Take direct control of any actuator. Manual commands override automation for a specified duration.</li>
                                    <li><strong>Manual Overrides:</strong> View a history of all manual interventions, who performed them, and why. Critical for trust and auditing.</li>
                                </ul>

                                <h5>4. Monitoring & Alerts</h5>
                                <ul>
                                    <li><strong>Alerts:</strong> Monitor all active and resolved alerts generated by the system based on sensor rule breaches. Review details and mark alerts as resolved.</li>
                                </ul>

                                <h5>5. User & System Management</h5>
                                <ul>
                                    <li><strong>Users:</strong> Manage all user accounts, including creating new users, editing their details, assigning roles (Admin, Staff, Normal), and moving them between teams.</li>
                                    <li><strong>Logout:</strong> Securely log out of the platform.</li>
                                </ul>
                            </div>
                        @endif

                        {{-- Staff Guide Tab --}}
                        @if(Auth::user()->role == 'staff')
                            <div class="tab-pane @if($activeTab == 'staff') active show @endif" id="staff_guide">
                                <h4>Staff Member's Guide to GrowSync</h4>
                                <p>As a Staff member, you have access to key operational and monitoring features. This guide covers your primary responsibilities within GrowSync.</p>

                                <h5>1. Dashboard Overview</h5>
                                <ul>
                                    <li><strong>Advanced Dashboard:</strong> Your landing page provides an overview of assigned farms, alerts, and automation status.</li>
                                </ul>

                                <h5>2. Farm Operations</h5>
                                <ul>
                                    <li><strong>Farms:</strong> View details of farms you have access to.</li>
                                    <li><strong>Crop Cycles:</strong> Monitor the progress of current and past crop cycles on your assigned farms.</li>
                                    <li><strong>Devices:</strong> View connected devices and their statuses.</li>
                                </ul>

                                <h5>3. Monitoring & Alerts</h5>
                                <ul>
                                    <li><strong>Alerts:</strong> Review all active and resolved alerts related to your assigned farms. You can view details and take resolution actions.</li>
                                </ul>

                                <h5>4. Blog & Training (Existing functionalities)</h5>
                                <ul>
                                    <li><strong>Posts:</strong> Manage blog posts.</li>
                                    <li><strong>Candidates:</strong> Manage training candidates.</li>
                                </ul>

                                <h5>5. Profile & Logout</h5>
                                <ul>
                                    <li>Manage your profile settings and securely log out.</li>
                                </ul>
                            </div>
                        @endif

                        {{-- Normal User Guide Tab --}}
                        @if(Auth::user()->role == 'normal')
                            <div class="tab-pane @if($activeTab == 'normal') active show @endif" id="normal_user_guide">
                                <h4>Normal User's Guide to GrowSync</h4>
                                <p>As a Normal User, your access is focused on viewing farm data and monitoring key information.</p>

                                <h5>1. Dashboard Overview</h5>
                                <ul>
                                    <li><strong>Advanced Dashboard:</strong> Your central point for viewing the status of your assigned farms.</li>
                                </ul>

                                <h5>2. Farm Information</h5>
                                <ul>
                                    <li><strong>Farms:</strong> View detailed information about the farms you are associated with.</li>
                                </ul>

                                <h5>3. Monitoring & Alerts</h5>
                                <ul>
                                    <li><strong>Alerts:</strong> View alerts related to your assigned farms to stay informed about critical events.</li>
                                </ul>

                                <h5>4. Profile & Logout</h5>
                                <ul>
                                    <li>Manage your profile settings and securely log out.</li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

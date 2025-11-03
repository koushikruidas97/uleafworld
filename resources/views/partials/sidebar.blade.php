<div class="col-sm-2 sidebar-bg mm-sidebar-wrapper" id="menu">
    <div class="sidebar-main">
       <span class="close-cross"><i class="fa-solid fa-xmark" onclick="togglemenu()"></i></span>
        <div class="account-sec">
            <div class="account-icon">
                <img src="{{ asset('backend/images/profile.png') }}" alt="">
            </div>
            <div class="account-text">
                <span>{{ session('user')->name }}</span>
                <small>ID : {{ session('user')->user_id }}</small>
            </div>
        </div>
        <div class="sidebar-menu mm-sidebar-menu">
            <ul>
                @php
                $pageform = Request::segment(1); // Get the first segment of the URL
                $user = session('user');
                @endphp

                @if ($user && $user->role === 'admin')
                <li class="mm-sidebar-dropdown">
                    <a href="#"><i class="fa fa-home"></i><span>Dashboard</span></a>
                    <div class="mm-sidebar-submenu" style="">
                        <ul>
                            <li class="{{ $pageform === '/admin/dashboard' ? 'active' : '' }}"><a href="/admin/dashboard">Dashboard</a></li>
                        </ul>
                    </div>
                </li>
                <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-users"></i><span>Member</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li class="{{ $pageform === 'admin/user/create' ? 'active' : '' }}"><a href="/admin/user/create">Add Member</a></li>
                                <li class="{{ $pageform === 'users' ? 'active' : '' }}"><a href="/users">Member List</a></li>
                                <!--<li><a href="direct-member-view">Direct Member List</a></li>-->
                                <li><a href="/admin/user/tree">Tree View</a></li>
                            </ul>
                        </div>
                    </li>
                <li class="mm-sidebar-dropdown">
                    <a href="#"><i class="fa fa-database"></i><span>Deposit</span></a>
                    <div class="mm-sidebar-submenu" style="display: none;">
                        <ul>
                            <li><a href="/admin/deposit/create">Fund Deposit</a></li>
                            <li><a href="/deposit">Deposit Request</a></li>
                            <li><a href="/alldeposit">All Deposit List</a></li>
                            <!--<li><a href="trx-deposite">TRX deposit</a></li>-->
                        </ul>
                    </div>
                </li>
               
                <!--<li class="{{ $pageform === 'investors' ? 'active' : '' }}">-->
                <!--    <a href="javascript:void(0)" onclick="window.location='/investors'">-->
                <!--        <i class="fas fa-user"></i> <!-- Changed icon for Investor Master -->
                <!--        Investor List-->
                <!--    </a>-->
                <!--</li>-->
              
                 <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fas fa-file-alt"></i><span> Plans</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/plans">Create Plan</a></li>
                                <li><a href="/plans">Plan List</a></li>
                            </ul>
                        </div>
                    </li>
                 <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-file"></i><span>Topup</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/admin/member/topup">Member Topup</a></li>
                                <li><a href="/topup-report">Topup Report</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-database"></i><span>Income</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <!--agent/reward-income
                                /agent/level-income
                                -->
                                
                                <li><a href="/admin/income/list">Income</a></li>
                            </ul>
                        </div>
                    </li>
                <!--<li class="{{ $pageform === 'investments' ? 'active' : '' }}">-->
                <!--    <a href="javascript:void(0)" onclick="window.location='/investments'">-->
                <!--        <i class="fas fa-piggy-bank"></i> <!-- Changed to piggy-bank for investments -->
                <!--        Investments List-->
                <!--    </a>-->
                <!--</li>-->
                <!--<li class="{{ $pageform === 'commissions' ? 'active' : '' }}">-->
                <!--    <a href="javascript:void(0)" onclick="window.location='/commissions'">-->
                <!--        <i class="fas fa-coins"></i> <!-- Changed to coins for commissions -->
                <!--        Transaction List-->
                <!--    </a>-->
                <!--</li>-->
                {{-- ✅ New Section Added for Withdrawals --}}
                <li class="mm-sidebar-dropdown">
                    <a href="#"><i class="fa fa-credit-card"></i><span>Withdrawals</span></a>
                    <div class="mm-sidebar-submenu" style="display: none;">
                        <ul>
                            <li><a href="/admin/withdrawals/pending">Pending Requests</a></li>
                            <li><a href="/admin/withdrawals/all">All Withdrawals</a></li>
                        </ul>
                    </div>
                </li>
                @endif
                </ul>
                
                @if ($user && $user->role === 'agent')
                <ul>
                    <!--<li class="mm-header-menu"><span>General</span></li>-->
                    
                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-home"></i><span>Dashboard</span></a>
                        <div class="mm-sidebar-submenu" style="">
                            <ul>
                                <li><a href="dashboard">Dashboard</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-diamond"></i><span>My Accounts</span></a>
                        <div class="mm-sidebar-submenu" style="">
                            <ul>
                                <li><a href="/agent/my-profile">My Profile</a></li>
                                <li><a href="/agent/my-bank">My Bank</a></li>
                                 <!--<li><a href="crypto-address">Crypto Address</a></li>-->
                                <li><a href="/agent/changePassword">My Password</a></li>
                            </ul>
                        </div>
                    </li>


                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-users"></i><span>Member</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                @php
                                    $userId = session('user.id');
                                    $hasDeposit = \App\Models\FundRequest::where('user_id', $userId)
                                                    ->where('status', 'approved')
                                                    ->exists();
                                @endphp
                                
                                @if($hasDeposit)
                                    <li><a href="/agent/create">Add Member</a></li>
                                    <li><a href="/agent/view-member">Member List</a></li>
                                    <li><a href="/agent/direct-member">Direct Member List</a></li>
                                    <!--<li><a href="/agent/level-view">Level View</a></li>-->
                                    <li><a href="/agent/binary-tree/">Tree View</a></li>
                                    <li><a href="/agent/referral/">My Referral</a></li>
                                @endif

                                <!--<li><a href="/agent/create">Add Member</a></li>-->
                                
                            </ul>
                        </div>
                    </li>

                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-database"></i><span>Deposit</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/agent/deposit/">INR Deposit</a></li>
                                <!--<li><a href="trx-deposite">TRX deposit</a></li>-->
                            </ul>
                        </div>
                    </li>

                     @if($hasDeposit)
                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-database"></i><span>Income</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <!--agent/reward-income
                                /agent/level-income
                                -->
                                
                                <li><a href="/agent/activation-rewards">Creative Matching Bonus</a></li>
                                <li><a href="/agent/awareness-rewards">Awareness Reward Bonus</a></li>
                                <li><a href="/agent/personal-team-bonus">Personal Team Bonus</a></li>
                                <li><a href="/agent/global/tree">Global Team Tree</a></li>
                                <li><a href="/agent/global/bonus">Global Team Level Bonuses</a></li>
                                <!--<li><a href="/agent/fast-track-bonus">Global Fast Track Bonuses</a></li>-->
                                <li>
                                    <a href="/agent/fast-track-bonus"> Fast Track Bonus
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                    @endif

                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-folder"></i><span>My Wallet</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/agent/fund-wallet">Fund Wallet</a></li>
                               <li><a href="/agent/withdraw">Working Wallet</a></li>
                            </ul>
                        </div>
                    </li>
                     
                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-file"></i><span>Topup</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/agent/selftopup">Self Topup</a></li>
                                <li><a href="/agent/self-topup-report">Self Topup Report</a></li>
                                <!--<li><a href="/agent/downlinetopup">Downline Topup</a></li>-->
                                <!--<li><a href="/agent/downline-topup-report">Downline Topup Report</a></li>-->
                                <!-- <li><a href="#">Self Topup</a></li>-->
                                <!--<li><a href="#">Self Topup Report</a></li>-->
                                <!--<li><a href="#">Downline Topup</a></li>-->
                                <!--<li><a href="#">Downline Topup Report</a></li>-->
                            </ul>
                        </div>
                    </li>
                  
                     @if($hasDeposit)
                    <li class="mm-sidebar-dropdown">
                        <a href="#"><i class="fa fa-reply"></i><span>Withdraw</span></a>
                        <div class="mm-sidebar-submenu" style="display: none;">
                            <ul>
                                <li><a href="/agent/withdraw">Withdraw Request</a></li>
                                <li><a href="/agent/withdraw-report">Withdraw Report</a></li>
                            </ul>
                        </div>
                    </li>
                    @endif
                    
                </ul>
               
                @endif
                @if ($user && $user->role === 'investor')
                 <li class="{{ $pageform === '/investor/dashboard' ? 'active' : '' }}">
                    <a href="javascript:void(0)" onclick="window.location='/investor/dashboard'">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="{{ $pageform === '/investor/investor/investments/' ? 'active' : '' }}">
                    <a href="javascript:void(0)" onclick="window.location='/investor/investor/investments/'">
                        <i class="fas fa-piggy-bank"></i> <!-- Changed to piggy-bank for investments -->
                        Investments List
                    </a>
                </li>
                @endif

                <li>
                    <a href="/logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>
    </div>
</div>
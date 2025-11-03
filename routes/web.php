<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\InvestmentController;
use App\Models\Commission;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InterestVoucherController;
use App\Http\Controllers\AccountsController;
use App\Http\Controllers\depositController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\GlobalTeamController;
use App\Http\Controllers\IncomeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [AuthController::class, 'showLogin'])->name('user.login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/create-account/{ref?}', [AuthController::class, 'createAccount'])->name('createAccount');
Route::post('/submit-account', [AuthController::class, 'signup'])->name('signup');
Route::post('/verify-otp', [AuthController::class, 'verifyAccountOtp'])->name('verifyAccount.otp');
Route::get('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');
Route::post('/login', [AuthController::class, 'doLogin']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('forgot.password');
Route::post('/forgot-password/send-otp', [AuthController::class, 'sendOtp'])->name('forgot.send.otp');
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyOtp'])->name('forgot.verify.otp');
Route::post('/forgot-password/reset-password', [AuthController::class, 'resetPassword'])->name('forgot.reset.password');

Route::get('/investment/{id}/receipt', [InvestmentController::class, 'downloadReceipt'])->name('investment.downloadReceipt');


// Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth.custom');

//Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth.custom');
Route::middleware(['auth.custom', 'role:admin'])->group(function () {

    // Dashboard
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'adminIndex'])->name('admin.dashboard');
    Route::get('/admin/fast-track-achievers', [DashboardController::class, 'fastTrackAchievers'])
    ->name('admin.fasttrack.achievers');


    // Agent Routes
    Route::get('/users', [AccountsController::class, 'AdminviewMember'])->name('agents.index');
    Route::get('/admin/user/create', [AccountsController::class, 'agentCreate'])->name('admin.agents.create');
    Route::post('/admin/user/store', [AccountsController::class, 'agentStore'])->name('admin.agents.store');
    Route::patch('/users/toggle-status/{id}', [AuthController::class, 'toggleStatus'])->name('agents.toggleStatus');
    Route::get('/admin/user/tree', [AccountsController::class, 'viewTree'])->name('admin.agents.tree');
    


    // Investor Routes
    Route::get('/investors', [InvestorController::class, 'index'])->name('investors.index');
    Route::get('/investors/create', [InvestorController::class, 'create'])->name('investors.create');
    Route::post('/investors', [InvestorController::class, 'store'])->name('investors.store');
    Route::get('/investor/investments/{investorid}', [InvestmentController::class, 'viewInvestment'])->name('investor.investments');
    Route::post('/investments/{id}/approve', [InvestmentController::class, 'approve'])->name('investments.approve');
    Route::post('/investments/{id}/reject', [InvestmentController::class, 'reject'])->name('investments.reject');


    // Plan & Investment Routes
    Route::resource('plans', PlanController::class)->except(['show']);
    Route::resource('investments', InvestmentController::class)->except(['show', 'edit', 'update', 'destroy']);
    Route::get('/investments/{id}/commissions', [App\Http\Controllers\InvestmentController::class, 'viewCommissions'])->name('investments.commissions');

    // Commission Route
    Route::get('commissions', function () {
        $commissions = Commission::with('investment', 'agent')->get();
        return view('commissions.index', compact('commissions'));
    })->name('commissions.index');

    Route::patch('/commissions/settle/{id}', [InterestVoucherController::class, 'settleCommissions'])->name('commissions.settle');


    Route::get('/investor/vouchers/{investorId}/{investmentId}', [InterestVoucherController::class, 'showVouchers'])->name('investor.vouchers');
    Route::patch('/voucher/settle/{id}', [InterestVoucherController::class, 'settle'])->name('voucher.settle');

    Route::get('/investor/voucher/download/{voucher}', [InterestVoucherController::class, 'downloadVoucher'])->name('voucher.download');
    Route::post('/investment/close/{id}', [InvestmentController::class, 'close'])->name('investment.close');
    Route::get('/user-tree', [AccountsController::class, 'userTreeView'])->name('user.tree');
    
    
     Route::get('/admin/deposit/create', [depositController::class, 'showAdminDepositForm'])->name('admin.deposit.create');
     Route::post('/admin/deposit/store', [depositController::class, 'AdminDepositstore'])->name('admin.deposit.store');
    Route::get('/deposit', [depositController::class, 'dipositRequest'])->name('dipositRequest');
    Route::post('/deposit/change-status/{id}', [depositController::class, 'changeDepositStatus'])->name('deposit.changeStatus');
     Route::get('/alldeposit', [depositController::class, 'allDepositList'])->name('alldeposit');
     
      Route::get('/admin/member/topup', [TopupController::class, 'adminTopupcreate'])->name('admin.member.topup');
      Route::post('/admin/member/topup/store', [TopupController::class, 'store'])->name('admin.member.topup.store');
     Route::get('/topup-report', [TopupController::class, 'toupReport'])->name('toupReport');
     Route::get('/topup/receipt/{id}', [TopupController::class, 'downloadReceipt'])->name('topup.receiptdownload');
     
     Route::get('/topup/{id}/vouchers', [TopupController::class, 'viewVouchers'])->name('topup.vouchers');
    Route::get('/topup/{id}/voucher/{month}/download', [TopupController::class, 'downloadVoucher'])->name('topup.voucher.download');
    Route::post('/voucher/settle/{topup_id}/{month}', [TopupController::class, 'settleVoucher'])->name('user.voucher.settle');
    Route::get('/topup/{id}/commissions', [TopupController::class, 'viewCommission'])->name('topup.viewCommission');

    Route::post('/topup/{id}/close', [TopupController::class, 'closeTopup'])->name('topup.close');
    
    
    // activation reward
    Route::get('/admin/activation-rewards', [App\Http\Controllers\RewardController::class, 'adminRewards'])
    ->name('admin.activationRewards');


    // income route
     Route::get('/admin/income/list', [IncomeController::class, 'index'])->name('admin.income.index');
      Route::get('/admin/creative-matching/{id}', [IncomeController::class, 'creativeMatching'])
        ->name('admin.creativeMatching');

    // if you want the others as well:
    Route::get('/admin/awareness-reward/{id}', [IncomeController::class, 'awarenessReward'])
        ->name('admin.awarenessReward');

    Route::get('/admin/personal-team/{id}', [IncomeController::class, 'personalTeam'])
        ->name('admin.personalTeam');

    Route::get('/admin/global-team-tree/{id}', [IncomeController::class, 'globalTeamTree'])
        ->name('admin.globalTeamTree');

    Route::get('/admin/global-team-level/{id}', [IncomeController::class, 'globalTeamLevel'])
        ->name('admin.globalTeamLevel');
        
         Route::get('/admin/fast-track-income/{id}', [IncomeController::class, 'fastTrack'])
        ->name('admin.fastTrack');
        
    Route::get('/admin/withdrawals/pending', [WithdrawController::class, 'pending'])->name('admin.withdrawals.pending');
    Route::post('/admin/withdrawals/approve/{id}', [WithdrawController::class, 'approve'])->name('admin.withdrawals.approve');
    Route::get('/admin/withdrawals/all', [WithdrawController::class, 'all'])->name('admin.withdrawals.all');
    
    // Edit user
    Route::get('/admin/user/edit/{id}', [AccountsController::class, 'editUser'])->name('admin.users.edit');
    Route::patch('/admin/user/update/{id}', [AccountsController::class, 'updateUser'])->name('admin.users.update');


});
Route::middleware(['auth.custom', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [DashboardController::class, 'agentIndex'])->name('agent.dashboard');
    Route::get('/agent/agents', [AgentController::class, 'downagent'])->name('agents.downagent');
    Route::get('/agent/investors', [InvestorController::class, 'agentinvestor'])->name('investors.agent');
    Route::get('/agent/investor/investments/{investorid}', [InvestmentController::class, 'viewInvestmentbyagent'])->name('investor.agentinvestments');
    Route::get('/agent/investor/vouchers/{investorId}/{investmentId}', [InterestVoucherController::class, 'showagentinvestorVouchers'])->name('agent.investor.vouchers');

    Route::get('/agent/investor/voucher/download/{voucher}', [InterestVoucherController::class, 'agentdownloadVoucher'])->name('agent.voucher.download');

    Route::get('/agent/plans', [PlanController::class, 'showagentPlan']);

    Route::get('/agent/investments/{id}/commissions', [App\Http\Controllers\InvestmentController::class, 'viewagentCommissions'])->name('investments.agentcommissions');

    // Route::get('commissions', function () {
    //     $commissions = Commission::with('investment', 'agent')->get();
    //     return view('commissions.index', compact('commissions'));
    // })->name('commissions.index');
    Route::get('/agent/investments/create/', [InvestmentController::class, 'create'])->name('agent.invest');
    Route::post('/agent/investments/store/', [InvestmentController::class, 'store'])->name('agent.investStore');
    Route::get('/agent/investor/investments/', [InvestmentController::class, 'viewInvestmentbyinvestor'])->name('investor.investorinvestments');
    Route::get('/agent/voucherlist/{investorId}/{investmentId}', [InterestVoucherController::class, 'showinvestorVoucherlist'])->name('investor.voucherlist');
    Route::get('/agent/download/voucher/{voucher}', [InterestVoucherController::class, 'downloadInvestorVoucher'])->name('investor.voucher.download');
    Route::get('/agent/referral/', [AuthController::class, 'referral'])->name('agent.referral');
    Route::get('/agent/user-tree', [AuthController::class, 'userTree'])->name('agentUser.tree');
    
    // My accounts all route here
    Route::get('/agent/my-profile', [AccountsController::class, 'myProfile'])->name('agent.myProfile');
    Route::post('/agent/profileUpdate', [AccountsController::class, 'profileUpdate'])->name('agent.profileUpdate');
    
    Route::get('/agent/my-bank', [AccountsController::class, 'myBank'])->name('agent.myBank');
    Route::post('/agent/bankUpdate', [AccountsController::class, 'bankUpdate'])->name('agent.bankUpdate');
    
     Route::get('/agent/changePassword', [AccountsController::class, 'changePassword'])->name('agent.changePassword');
    Route::post('/agent/passwordUpdate', [AccountsController::class, 'passwordUpdate'])->name('agent.passwordUpdate');
    
    Route::get('/agent/create', [AccountsController::class, 'memberFormShow'])->name('agent.memberFormShow');
    Route::post('/agent/submit', [AccountsController::class, 'create'])->name('agent.create');
    Route::match(['get', 'post'], '/agent/view-member', [AccountsController::class, 'viewMember'])->name('view.member');
    Route::get('/agent/my-direct', [AccountsController::class, 'myDirect'])->name('member.mydirect');

    Route::match(['get', 'post'], '/agent/direct-member', [AccountsController::class, 'directMember'])->name('view.directMember');
    Route::match(['get', 'post'], '/agent/level-view', [AccountsController::class, 'levelView'])->name('view.levelView');
    
    Route::get('/agent/deposit/', [depositController::class, 'showDepositForm'])->name('deposit.showDepositForm');
    Route::post('/agent/deposit/store', [depositController::class, 'store'])->name('deposit.store');
    
    Route::get('/agent/fund-wallet', [depositController::class, 'fundWallet'])->name('agent.fundWallet');
    
    Route::get('/agent/withdraw', [WithdrawController::class, 'withdrawFormShow'])->name('agent.withdrawFormShow');
    Route::post('/agent/withdraw', [WithdrawController::class, 'store'])->name('agent.withdraw.store');
    Route::get('/agent/withdraw-report', [WithdrawController::class, 'index'])->name('withdraw.index');

    Route::get('/agent/selftopup', [TopupController::class, 'create'])->name('selftopup.create');
    Route::post('/agent/selftopup', [TopupController::class, 'store'])->name('selftopup.store');
    Route::get('/agent/self-topup-report', [TopupController::class, 'selfTopupReport'])->name('selftopup.report');
    Route::get('/agent/topup/receipt/{id}', [TopupController::class, 'downloadReceipt'])->name('topup.receipt');
    
    Route::get('/agent/downlinetopup', [TopupController::class, 'downlinetopupcreate'])->name('downlinetopup.create');
    Route::post('/agent/downlinetopup', [TopupController::class, 'downlinetopupstore'])->name('downlinetopup.store');
    Route::get('/agent/downline-topup-report', [TopupController::class, 'downlineTopupReport'])->name('downlinetopup.report');
    
    
    Route::get('/agent/topup/{id}/vouchers', [TopupController::class, 'agentviewVouchers'])->name('agent.topup.vouchers');
    Route::get('/agent/topup/{id}/voucher/{month}/download', [TopupController::class, 'agentdownloadVoucher'])->name('agent.topup.voucher.download');
    Route::get('/agent/topup/{id}/commissions', [TopupController::class, 'agentviewCommission'])->name('agent.topup.viewCommission');
    
     Route::get('/downagent/topup/{id}/vouchers', [TopupController::class, 'downagentviewVouchers'])->name('downagent.topup.vouchers');
    Route::get('/downagent/topup/{id}/voucher/{month}/download', [TopupController::class, 'downagentdownloadVoucher'])->name('downagent.topup.voucher.download');
    Route::get('/downagent/topup/{id}/commissions', [TopupController::class, 'downagentviewCommission'])->name('downagent.topup.viewCommission');
    
     Route::get('/agent/reward-income', [TopupController::class, 'rewardIncome'])->name('rewardIncome');
     
     Route::get('/agent/level-income', [TopupController::class, 'levelIncome'])->name('levelIncome');
     
     
     // activation reward
     Route::get('/agent/activation-rewards', [App\Http\Controllers\RewardController::class, 'userRewards'])
    ->name('agent.activationRewards');
    
    Route::get('/agent/awareness-rewards', [App\Http\Controllers\RewardController::class, 'agentAwarenessReward'])->name('awareness.rewards');
    Route::get('/agent/personal-team-bonus', [App\Http\Controllers\BonusController::class, 'personalTeamBonus'])->name('personal.team.bonus');
    Route::get('/agent/fast-track-bonus', [App\Http\Controllers\BonusController::class, 'fastTrackReport'])->name('global.fasttrack.bonus');
    Route::get('/agent/global-matching-bonus', [App\Http\Controllers\BonusController::class, 'globalMatchingBonusReport'])->name('global.matching.bonus');


    Route::get('/agent/binary-tree/{userId?}', [AccountsController::class, 'viewTree'])
    ->name('member.tree');
    
     Route::get('/agent/global/tree', [GlobalTeamController::class, 'showTree'])->name('global.tree');
    Route::get('/agent/global/bonus', [GlobalTeamController::class, 'showBonus'])->name('global.bonus');
    
    Route::get('/agent/fast-track-bonus', [IncomeController::class, 'agentFastTrack'])->name('agent.fastTrackBonus');
    
    Route::get('/agent/my-team', [AccountsController::class, 'myTeam'])->name('member.myteam');


});
Route::middleware(['auth.custom', 'role:investor'])->group(function () {
    Route::get('/investor/dashboard', [DashboardController::class, 'investorIndex'])->name('investor.dashboard');

});

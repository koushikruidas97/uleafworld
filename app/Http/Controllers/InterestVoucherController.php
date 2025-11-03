<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Investor;
use App\Models\InterestVoucher;
use App\Models\Investment;
use App\Models\Commission;
use Carbon\Carbon;

class InterestVoucherController extends Controller
{

    public function showVouchers($investorId, $investmentId)
    {
        $vouchers = InterestVoucher::where('investor_id', $investorId)
            ->where('investment_id', $investmentId)
            ->get();

        $investor = Investor::find($investorId); // Optional: for displaying investor name

        return view('voucher.investors.index', compact('vouchers', 'investmentId', 'investor'));
    }

    public function settle($id)
    {
        $voucher = InterestVoucher::findOrFail($id);
        $voucher->settled = true;
        $voucher->save();

        return back()->with('success', 'Voucher marked as settled.');
    }
    public function downloadVoucher($id)
    {
        $voucher = InterestVoucher::with('investor', 'investment.plan')->findOrFail($id);

        $investor = $voucher->investor;
        $investment = $voucher->investment;

        $pdf = PDF::loadView('voucher.investors.pdf', compact('voucher', 'investor', 'investment'));
        return $pdf->download('Voucher_' . $voucher->id . '.pdf');
    }
    public function settleCommissions($id)
    {
        $commission = Commission::findOrFail($id);
        $commission->settled_at = Carbon::now(); // Set timestamp, not boolean
        $commission->save();

        return back()->with('success', 'Commission marked as settled.');
    }

    public function showagentinvestorVouchers($investorId, $investmentId)
    {
        $vouchers = InterestVoucher::where('investor_id', $investorId)
            ->where('investment_id', $investmentId)
            ->get();

        $investor = Investor::find($investorId); // Optional: for displaying investor name
        return view('voucher.investors.index', compact('vouchers', 'investmentId', 'investor'));
    }
    public function agentdownloadVoucher($id)
    {
        $voucher = InterestVoucher::with('investor', 'investment.plan')->findOrFail($id);

        $investor = $voucher->investor;
        $investment = $voucher->investment;

        $pdf = PDF::loadView('voucher.investors.pdf', compact('voucher', 'investor', 'investment'));
        return $pdf->download('Voucher_' . $voucher->id . '.pdf');
    }
    public function showinvestorVoucherlist($investorId,$investmentId)
    {
        $vouchers = InterestVoucher::where('investor_id', $investorId)
            ->where('investment_id', $investmentId)
            ->get();

        $investor = Investor::find($investorId); // Optional: for displaying investor name
        return view('voucher.investors.index', compact('vouchers', 'investmentId', 'investor'));
    }
    public function downloadInvestorVoucher($id)
    {
        $voucher = InterestVoucher::with('investor', 'investment.plan')->findOrFail($id);

        $investor = $voucher->investor;
        $investment = $voucher->investment;

        $pdf = PDF::loadView('voucher.investors.pdf', compact('voucher', 'investor', 'investment'));
        return $pdf->download('Voucher_' . $voucher->id . '.pdf');
    }
}

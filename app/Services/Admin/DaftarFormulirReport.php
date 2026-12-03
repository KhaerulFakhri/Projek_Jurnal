<?php

namespace App\Services\Admin;

use App\Models\PengajuanPembiayaan;
use App\Services\BsiLogo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DaftarFormulirReport
{
    /**
     * Build the same filtered and ordered query for the list and PDF export.
     */
    public function query(Request $request): Builder
    {
        $query = PengajuanPembiayaan::query()
            ->latest()
            ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('no_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhere('no_ktp_pemohon', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $user): Builder => $user->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query;
    }

    /**
     * @return Collection<int, PengajuanPembiayaan>
     */
    public function rowsForPdf(Request $request): Collection
    {
        return $this->query($request)
            ->with('user')
            ->get();
    }

    public function logoDataUri(BsiLogo $logo): string
    {
        return $logo->dataUri();
    }
}

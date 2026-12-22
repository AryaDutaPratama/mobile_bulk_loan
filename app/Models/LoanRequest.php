<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
    protected $table = 'loan_requests';
    protected $primaryKey = 'loan_request_id';

    // app/Models/LoanRequest.php

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email_peminjam',
        'no_identitas',
        'no_hp',
        'jabatan_peminjam',
        'nama_instansi',
        'jenis_instansi',
        'alamat_instansi',
        'email_instansi',
        'telepon_instansi',
        'tanggal_pinjam',
        'durasi_peminjaman',
        'jumlah_buku',
        'surat_pengajuan',
        'status',
        'current_step',
        'approved_at',
        'alasan_penolakan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_loan_request', 'loan_request_id', 'category_id');
    }

    public function loan()
    {
        return $this->hasOne(Loan::class, 'loan_request_id', 'loan_request_id');
    }
    
}

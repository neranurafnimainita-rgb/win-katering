<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Struktur database sesuai Diagram Class Entitas (C.3):
 * pengguna, pelanggan, menu, pesanan, detail_pesanan, pembayaran.
 */
class CreateTabelWinKatering extends Migration
{
    private array $engine = [];

    private function id(string $nama): array
    {
        return [$nama => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true]];
    }

    private function fk(string $nama): array
    {
        return [$nama => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true]];
    }

    public function up()
    {
        // MySQL: pakai InnoDB agar foreign key berfungsi
        $this->engine = $this->db->DBDriver === 'MySQLi' ? ['ENGINE' => 'InnoDB'] : [];

        // pengguna
        $this->forge->addField($this->id('id_pengguna') + [
            'nama_pengguna' => ['type' => 'VARCHAR', 'constraint' => 50],
            'username'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'password'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['karyawan', 'pemilik']],
        ]);
        $this->forge->addPrimaryKey('id_pengguna');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('pengguna', true, $this->engine);

        // pelanggan
        $this->forge->addField($this->id('id_pelanggan') + [
            'nama_pelanggan' => ['type' => 'VARCHAR', 'constraint' => 50],
            'no_telepon'     => ['type' => 'VARCHAR', 'constraint' => 15],
            'alamat'         => ['type' => 'TEXT'],
        ]);
        $this->forge->addPrimaryKey('id_pelanggan');
        $this->forge->createTable('pelanggan', true, $this->engine);

        // menu
        $this->forge->addField($this->id('id_menu') + [
            'nama_menu'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'kategori'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'harga'       => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status_menu' => ['type' => 'ENUM', 'constraint' => ['tersedia', 'habis'], 'default' => 'tersedia'],
        ]);
        $this->forge->addPrimaryKey('id_menu');
        $this->forge->createTable('menu', true, $this->engine);

        // pesanan
        $this->forge->addField($this->id('id_pesanan') + $this->fk('id_pelanggan') + $this->fk('id_pengguna') + [
            'tanggal_pesan'       => ['type' => 'DATE'],
            'tanggal_pengantaran' => ['type' => 'DATE'],
            'total_harga'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status_pesanan'      => ['type' => 'ENUM', 'constraint' => ['diproses', 'diantar', 'selesai'], 'default' => 'diproses'],
        ]);
        $this->forge->addPrimaryKey('id_pesanan');
        $this->forge->addForeignKey('id_pelanggan', 'pelanggan', 'id_pelanggan', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_pengguna', 'pengguna', 'id_pengguna', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pesanan', true, $this->engine);

        // detail_pesanan
        $this->forge->addField($this->id('id_detail') + $this->fk('id_pesanan') + $this->fk('id_menu') + [
            'jumlah'   => ['type' => 'INT', 'constraint' => 11],
            'subtotal' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addPrimaryKey('id_detail');
        $this->forge->addForeignKey('id_pesanan', 'pesanan', 'id_pesanan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_menu', 'menu', 'id_menu', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('detail_pesanan', true, $this->engine);

        // pembayaran
        $this->forge->addField($this->id('id_pembayaran') + $this->fk('id_pesanan') + $this->fk('id_pengguna') + [
            'tanggal_bayar'     => ['type' => 'DATE'],
            'jenis_pembayaran'  => ['type' => 'ENUM', 'constraint' => ['DP', 'pelunasan']],
            'metode_bayar'      => ['type' => 'ENUM', 'constraint' => ['tunai', 'transfer', 'qris']],
            'total_tagihan'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'jumlah_bayar'      => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'sisa_bayar'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'kembalian'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status_pembayaran' => ['type' => 'ENUM', 'constraint' => ['DP', 'lunas']],
        ]);
        $this->forge->addPrimaryKey('id_pembayaran');
        $this->forge->addForeignKey('id_pesanan', 'pesanan', 'id_pesanan', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_pengguna', 'pengguna', 'id_pengguna', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('pembayaran', true, $this->engine);
    }

    public function down()
    {
        foreach (['pembayaran', 'detail_pesanan', 'pesanan', 'menu', 'pelanggan', 'pengguna'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}

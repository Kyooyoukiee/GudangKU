<?php

use App\Models\Gudang;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the next inventory number on the create form', function () {
    Gudang::create([
        'no' => 12,
        'nama_barang' => 'Keyboard',
        'stok' => 5,
        'harga' => '100000',
    ]);

    $this->get(route('gudang.showCreateForm'))
        ->assertOk()
        ->assertSee('value="13" readonly', false);
});

it('assigns the next inventory number when storing an item', function () {
    Gudang::create([
        'no' => 7,
        'nama_barang' => 'Mouse',
        'stok' => 3,
        'harga' => '50000',
    ]);

    $this->post(route('gudang.store'), [
        'no' => 900,
        'nama_barang' => 'Keyboard',
        'stok' => 5,
        'harga' => 100000,
    ])->assertRedirect(route('gudang.index'));

    $this->assertDatabaseHas('gudangs', [
        'no' => 8,
        'nama_barang' => 'Keyboard',
        'stok' => 5,
    ]);
});

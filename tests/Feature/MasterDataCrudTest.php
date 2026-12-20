<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_crud_and_api_work(): void
    {
        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Categories');

        $this->post(route('categories.store'), [
            'name' => 'Minuman Dingin',
            'description' => 'Aneka minuman segar',
        ])->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Minuman Dingin')->firstOrFail();
        $this->assertSame('minuman-dingin', $category->slug);

        $this->getJson(route('categories.api'))
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Minuman Dingin',
                'slug' => 'minuman-dingin',
            ]);

        $this->put(route('categories.update', $category), [
            'name' => 'Minuman Hangat',
            'description' => 'Kopi dan teh',
        ])->assertRedirect(route('categories.index'));

        $category->refresh();
        $this->assertSame('Minuman Hangat', $category->name);
        $this->assertSame('minuman-hangat', $category->slug);

        $this->deleteJson(route('categories.destroy', $category))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_members_crud_and_api_work(): void
    {
        $this->get(route('members.index'))
            ->assertOk()
            ->assertSee('Members');

        $this->post(route('members.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 1',
            'status' => 'Active',
        ])->assertRedirect(route('members.index'));

        $member = Member::where('email', 'budi@example.com')->firstOrFail();
        $this->assertStringStartsWith('MBR-', $member->code);

        $this->getJson(route('members.api'))
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Budi Santoso',
                'status' => 'Active',
            ]);

        $this->put(route('members.update', $member), [
            'code' => $member->code,
            'name' => 'Budi Updated',
            'email' => 'budi@example.com',
            'phone' => '081299998888',
            'address' => 'Jl. Sudirman No. 2',
            'status' => 'Inactive',
        ])->assertRedirect(route('members.index'));

        $member->refresh();
        $this->assertSame('Budi Updated', $member->name);
        $this->assertSame('Inactive', $member->status);

        $this->deleteJson(route('members.destroy', $member))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_users_crud_and_api_work(): void
    {
        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Users');

        $this->post(route('users.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@ziemarket.test',
            'role' => 'Cashier',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'siti@ziemarket.test')->firstOrFail();
        $this->assertSame('Cashier', $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $this->getJson(route('users.api'))
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Siti Aminah',
                'email' => 'siti@ziemarket.test',
                'role' => 'Cashier',
            ])
            ->assertJsonMissing(['password' => $user->password]);

        $this->put(route('users.update', $user), [
            'name' => 'Siti Admin',
            'email' => 'siti@ziemarket.test',
            'role' => 'Admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));

        $user->refresh();
        $this->assertSame('Siti Admin', $user->name);
        $this->assertSame('Admin', $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $this->deleteJson(route('users.destroy', $user))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}

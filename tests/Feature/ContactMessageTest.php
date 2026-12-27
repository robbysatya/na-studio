<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_message_is_stored(): void
    {
        $this->post('/pesan', [
            'name' => 'Budi Santoso',
            'contact' => '081234567890',
            'body' => 'Saya ingin desain rumah 120 m².',
        ])->assertRedirect('/')->assertSessionHas('status');

        $this->assertDatabaseHas('messages', [
            'name' => 'Budi Santoso',
            'contact' => '081234567890',
            'is_read' => false,
        ]);
    }

    public function test_invalid_message_is_rejected(): void
    {
        $this->from('/')
            ->post('/pesan', [
                'name' => '',
                'contact' => '',
                'body' => '',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['name', 'contact', 'body']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_message_body_is_limited(): void
    {
        $this->from('/')
            ->post('/pesan', [
                'name' => 'Budi',
                'contact' => 'budi@example.com',
                'body' => str_repeat('a', 2001),
            ])
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_viewing_a_message_does_not_change_its_read_state(): void
    {
        $message = Message::factory()->create(['is_read' => false]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Tandai sudah dibaca');

        $this->assertDatabaseHas('messages', ['id' => $message->id, 'is_read' => false]);
    }

    public function test_admin_can_toggle_message_read_state(): void
    {
        $message = Message::factory()->create(['is_read' => false]);
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.messages.show', $message))
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect(route('admin.messages.show', $message))
            ->assertSessionHas('status', 'Pesan ditandai sudah dibaca.');

        $this->assertDatabaseHas('messages', ['id' => $message->id, 'is_read' => true]);

        $this->actingAs($admin)
            ->from(route('admin.messages.show', $message))
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect(route('admin.messages.show', $message))
            ->assertSessionHas('status', 'Pesan ditandai belum dibaca.');

        $this->assertDatabaseHas('messages', ['id' => $message->id, 'is_read' => false]);
    }
}

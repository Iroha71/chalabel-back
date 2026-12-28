<?php

use App\Models\Character;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('ログインユーザーのキャラクターを公開項目のみで返す', function () {
    $user = User::factory()->create();
    $character = Character::factory()->create([
        'user_id' => $user->id,
        'name' => 'アリス',
        'gender' => 1,
        'role' => '魔法使い',
        'backbone' => '北の村出身',
        'description' => '好奇心旺盛な少女',
    ]);

    $response = $this->actingAs($user, 'api')->getJson(route('characters.index'));

    $response->assertOk()->assertExactJson([
        'data' => [
            [
                'id' => $character->id,
                'name' => 'アリス',
                'gender' => 1,
                'role' => '魔法使い',
                'backbone' => '北の村出身',
                'description' => '好奇心旺盛な少女',
            ],
        ],
    ]);
});

test('他ユーザーのキャラクターは含めず、自分のキャラクターをすべて返す', function () {
    $user = User::factory()->create();
    $ownCharacters = Character::factory()->count(2)->create(['user_id' => $user->id]);
    Character::factory()->create();

    $response = $this->actingAs($user, 'api')->getJson(route('characters.index'));

    $response->assertOk();
    expect($response->json('data.*.id'))->toEqualCanonicalizing($ownCharacters->modelKeys());
});

test('自分のキャラクターが存在しない場合は空の配列を返す', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'api')->getJson(route('characters.index'));

    $response->assertOk()->assertExactJson(['data' => []]);
});

test('未認証の場合は401を返す', function () {
    $response = $this->getJson(route('characters.index'));

    $response->assertUnauthorized();
});

<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Task>
     */
    protected $model = Task::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement(['open', 'closed']),
            'author_id' => User::factory(),
            'assignee_id' => $this->faker->boolean(70) ? User::factory() : null,
        ];
    }

    /**
     * Indicate that the task is open.
     */
    public function open(): self
    {
        return $this->state(fn () => ['status' => 'open']);
    }

    /**
     * Indicate that the task is closed.
     */
    public function closed(): self
    {
        return $this->state(fn () => ['status' => 'closed']);
    }
}

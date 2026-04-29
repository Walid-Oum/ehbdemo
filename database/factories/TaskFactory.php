<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *$table->id();
     * $table->string('title');
     * $table->Text('description');
     * $table->dateTime('due_date');
     * $table->enum('priority', ['low', 'medium', 'high']);
     * $table->boolean('completed');
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'due_date' => $this->faker->date(),
            'completed' => $this->faker->boolean(),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),




            //
        ];
    }
}

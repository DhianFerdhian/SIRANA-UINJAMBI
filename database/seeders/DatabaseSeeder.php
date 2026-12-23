public function run(): void
{
    $this->call([
        AdminSeeder::class,
        DataAwalSeeder::class,
    ]);
}
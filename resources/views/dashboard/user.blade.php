<x-app-layout>
  <x-slot name="header">
    <h2 class="font-heading text-xl">User Dashboard</h2>
  </x-slot>

  <div class="container mx-auto px-4">
    <h1 class="text-2xl font-heading">User Dashboard</h1>
    <p class="mt-2">Selamat datang, {{ auth()->user()->name }}.</p>
  </div>
</x-app-layout>
<div class="overflow-x-auto">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-brand-bg">
      <tr>
        {{ $head ?? '' }}
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-100">
      {{ $slot }}
    </tbody>
  </table>
</div>
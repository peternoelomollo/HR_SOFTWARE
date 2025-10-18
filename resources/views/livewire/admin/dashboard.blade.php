<div>
    {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
    <div class="relative mb-6 w-full">
        <flux:heading size="xl">
            Dashboard
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            Welcome {{ auth()->user()->name  }};
            <br>
            of email:{{ auth()->user()->email }}
        </flux:subheading>
        <flux:separator/>
    </div>
</div>

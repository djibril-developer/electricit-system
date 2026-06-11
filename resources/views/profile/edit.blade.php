<x-app-layout>
    @section('page-title', 'Profile')
    @section('page-subtitle', 'Manage your account settings')

    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Profile Information -->
        <div class="glass-card p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="glass-card p-8">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="glass-card p-8 border-red-500/20">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>

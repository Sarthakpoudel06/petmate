<?php 
include 'includes/header.php'; 
?>

<title>Sign Up - Petmate</title>

<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden bg-gray-50">
    <div class="flex flex-1 items-center justify-center p-8 lg:p-12">
        <div class="flex w-full max-w-md flex-col gap-8 bg-white p-8 rounded-2xl shadow-lg">
            
            <!-- Header Section -->
            <div class="flex flex-col gap-4 text-center">
                <div class="flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-4xl text-primary">pets</span>
                    <span class="text-3xl font-bold">Petmate</span>
                </div>
                <div class="flex flex-col gap-1">
                    <p class="text-4xl font-black">Join the Petmate Family</p>
                    <p class="text-base font-normal">Create your account to find your new best friend.</p>
                </div>
            </div>
            
            <!-- Signup Form -->
            <form class="flex flex-col gap-6" action="process_signup.php" method="POST">
                <label class="flex flex-col">
                    <p class="pb-2 text-base font-medium">Full Name</p>
                    <input name="full_name" class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" placeholder="Enter your full name" type="text" required />
                </label>

    <label class="flex flex-col">
    <p class="pb-2 text-base font-medium">Email Address</p>
    <input 
        name="email" 
        class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" 
        placeholder="Enter your email address" 
        type="email" 
        pattern="[A-Za-z0-9._%+-]+@[A-Za-z]+\.[A-Za-z]{2,}" 
        title="Enter a valid email like name@gmail.com" 
        required
    />
</label>


                <!-- <label class="flex flex-col">
                    <p class="pb-2 text-base font-medium">Email Address</p>
                    <input name="email" class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" placeholder="Enter your email address" type="email" required />
                </label> -->

                <label class="flex flex-col">
    <p class="pb-2 text-base font-medium">Phone</p>

    <input 
        name="contact_info"
        class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300"
        placeholder="Enter your phone number"
        type="text"
        required
        maxlength="10"
        pattern="[0-9]{10}"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
        title="Please enter a valid 10-digit phone number"
    />
</label>

                <style>
                    /* Remove arrows (Chrome, Safari, Edge, Opera) */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
                </style>

                
                <!-- <label class="flex flex-col">
                    <p class="pb-2 text-base font-medium">Phone</p>
                    <input name="contact_info" class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" placeholder="Enter your phone number" type="text" required />
                </label> -->
                
                <label class="flex flex-col">
                    <p class="pb-2 text-base font-medium">Password</p>
                    <input name="password" class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" placeholder="Create a password (min. 6 characters)" type="password" required />
                </label>
                
                <label class="flex flex-col">
                    <p class="pb-2 text-base font-medium">Confirm Password</p>
                    <input name="confirm_password" class="form-input w-full rounded-lg h-14 p-[15px] border border-gray-300" placeholder="Confirm your password" type="password" required />
                </label>
                
                <button type="submit" class="w-full h-14 rounded-lg bg-primary-alt text-white text-base font-bold hover:bg-orange-500 transition">
                    Sign Up
                </button>
            </form>
            
            <!-- Footer -->
            <p class="text-center text-sm">
                Already have an account? 
                <a class="font-bold text-primary-alt hover:underline" href="login.php">Log In</a>
            </p>
        </div>
    </div>
</div>

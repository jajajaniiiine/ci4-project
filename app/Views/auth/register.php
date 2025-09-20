<?=$this->extend("layout/auth_layout")?>

<?=$this->section("content")?>

<div class="flex h-screen items-center justify-center">
  <div class="border-2 rounded-md shadow-xl p-5 w-96">
    <h1 class="text-center uppercase font-bold">Register</h1>
    <hr class="my-4"/>
    <form>
        <div class="flex flex-col mb-3">
          <label for="firstName">First Name</label>
          <input
            class="border p-2 rounded-md"
            type="text"
            id="firstName"
            name="firstName"
            required
            placeholder="Enter your first name"
          />
        </div>
        <div class="flex flex-col mb-3">
          <label for="lastName">Last Name</label>
          <input
            class="border p-2 rounded-md"
            type="text"
            id="lastName"
            name="lastName"
            required
            placeholder="Enter your last name"
          />
        </div>
        <div class="flex flex-col mb-3">
          <label for="username">Username</label>
          <input
            class="border p-2 rounded-md"
            type="text"
            id="username"
            name="username"
            required
            placeholder="Enter your username"
          />
        </div>
        <div class="flex flex-col mb-3">
          <label for="email">Email Address</label>
          <input
            class="border p-2 rounded-md"
            type="email"
            id="email"
            name="Email"
            required
            placeholder="Enter your email address"
          />
        </div>
        <div class="flex flex-col mb-3">
          <label for="password">Password</label>
          <input
            class="border p-2 rounded-md"
            type="password"
            id="password"
            name="password"
            required
            placeholder="Enter your password"
          />
        </div>
        
        <button type="submit" class="border rounded-md text-white bg-red-500 w-full p-2 hover:bg-red-700">Register</button>
      </form>
      <hr class="my-4"/>
      <p class="text-center">Already have an account? <a class="hover:text-red-600" href="/auth/login">Login</a></p>
    </div>
</div>

<?=$this->endSection()?>
  
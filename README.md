# GymLink - Fitness Comparison Platform

## Tech stuff

I used Laravel for the backend (because it's solid) and Vue.js for the frontend (because it's fast). No database needed - everything runs on JSON data so it's super easy to set up.

- PHP 8.2
- Laravel 12
- Vue 3 (with the new Composition API)
- Bootstrap for styling
- Vite for building

## Getting it running

### 1. Install everything

```bash
# Get the PHP stuff
composer install

# Get the JavaScript stuff  
npm install
```

### 2. Set up the environment

```bash
# Copy the environment file
cp .env.example .env

# Generate the app key
php artisan key:generate
```

**Important**: Make sure to set `SESSION_DRIVER=file` in your `.env` file. This is needed for the app to work properly.

### 3. Start the servers

You'll need two terminals running:

```bash
# Terminal 1: Start Laravel
php artisan serve

# Terminal 2: Start the frontend build process
npm run dev
```

### 4. Open it up

Go to `http://localhost:8000` in your browser and you should see it working!

## Adding more data

Want to add more gyms? Just edit the `fitness_businesses.json` file. The structure is pretty obvious:

```json
{
  "id": 9,
  "name": "Your Gym Name",
  "category": "Gym", 
  "location": "Your City",
  "price": 40,
  "services": ["PT", "Group Classes"],
  "vibe": "Community & Support",
  "description": "Your description here",
  "rating": 4.5
}
```

## Building for production

```bash
npm run build
```

## My approach

I focused on making something that actually works rather than over-engineering it. Started with a simple JSON file for data (no database setup needed), used Laravel for the API because it's reliable, and Vue 3 for the frontend because it's fast and modern.

The natural language search was the interesting part - it's not perfect but handles basic queries like "cheap yoga" pretty well. I kept the UI clean with Bootstrap so I didn't spend forever on CSS.

## Bonus features

- **Natural language search**: You can type "cheap yoga near me" and it actually finds relevant results
- **Real-time price filtering**: Updates results as you type (with a small delay to avoid too many requests)
- **Smart recommendations**: The modal suggests places based on your fitness goals and budget
- **Responsive design**: Works on mobile, tablet, and desktop

<?php loadPartial('head'); ?>
<?php loadPartial('navbar');  ?>
<?php loadPartial('top-banner');  ?>



<!-- Job Listings -->
<section>
  <div class="container mx-auto p-4 mt-4">
    <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">Recent Jobs</div>

    <!-- La règle grid grid-cols-1 md:grid-cols-3 dans class affichait le formulaire à 1/3 de son contenu,
     je l'ai enlevé pour qu'il prenne toute la largeur -->

    <div class="gap-4 mb-6">

      <!-- Fromulaire changé de place et qui résout le problème d'affichage du grid -->
      <form action="/listings" method="GET" class="bg-white rounded-lg shadow-md p-4 mb-6">

        <label for="city" class="block font-semibold mb-2">Filter by city</label>

        <div class="flex gap-3">
          <input
            type="text"
            id="city"
            name="city"
            placeholder="Enter a city"
            value="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>"
            class="border border-gray-300 rounded p-2 flex-1">


          <!-- Le texte Search n'apparaissait pas à cause que la classe était 'text-white', 
             je l'ai corrigé avec 'text-black'-->
          <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded">
            Search
          </button>

          <a href="/listings" class="bg-gray-200 px-4 py-2 rounded">
            Reset
          </a>
        </div>
      </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <?php if (empty($listings)): ?>
        <p class="text-center text-gray-600">
          No job listings found for this city.
        </p>
      <?php else: ?>
        <?php foreach ($listings as $listing): ?>
          <!-- Job Listings -->
          <div class="rounded-lg shadow-md bg-white">
            <div class="p-4">
              <h2 class="text-xl font-semibold"><?= $listing->title ?></h2>
              <p class="text-gray-700 text-lg mt-2">
                <?= $listing->description ?>
              </p>
              <ul class="my-4 bg-gray-100 p-4 rounded">
                <li class="mb-2"><strong>Salary:</strong> <?= formatSalary($listing->salary) ?></li>
                <li class="mb-2">
                  <strong>Location:</strong> <?= $listing->city ?>,<?= $listing->state ?>
                  <span
                    class="text-xs bg-blue-500 text-white rounded-full px-2 py-1 ml-2">Local</span>
                </li>
                <li class="mb-2">
                  <strong>Tags:</strong> <?= $listing->tags ?>
                </li>
              </ul>
              <a href="/listing?id=<?= $listing->id ?>"
                class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                Details
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>


</section>

<?php loadPartial('bottom-banner');  ?>
<?php loadPartial('footer');  ?>
<?php // Shared by the register page and the admin staff form. Needs $person. ?>
<label>Name<input name="name" value="<?= e($person['name']) ?>" maxlength="30" autocomplete="name" required></label>
<label>Email<input type="email" name="email" value="<?= e($person['email']) ?>" maxlength="50" autocomplete="email" required></label>
<label>Mobile number<input type="tel" name="phone" value="<?= e($person['phone']) ?>" pattern="[0-9]{10}" title="10 digits" autocomplete="tel-national" required></label>
<label>City<input name="city" value="<?= e($person['city']) ?>" maxlength="20" required></label>

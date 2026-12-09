# Mobile Menu Overlays

DigiFlash ships three designs for the menu that opens from the menu button on phones: Light, Dark and Side drawer. They need WordPress 7.0 or later, where the Navigation block can open a design from the Navigation Overlay area instead of its default white panel.

### What you need

On WordPress 7.0 and later the three designs appear on their own. On older versions they stay hidden, and the Navigation block keeps its default menu. A child theme of DigiFlash gets them too, with or without its own theme.json file.

Until you pick a design, your header and its menu stay exactly as they were before the update.

### Choosing a design

1. Go to Appearance > Editor and open the header of your site.
2. Select the Navigation block in the header.
3. In the block settings, find Overlay template and pick Mobile menu: Light, Mobile menu: Dark or Mobile menu: Side drawer.
4. Save the header, then open your site on a phone to check it.

### What each design looks like

Light covers the screen with a white panel, with your site name and the close button at the top and the links in large type. Dark uses the same layout on the dark color of your palette. Side drawer opens a white panel on the right over a shaded view of the page, with the links in the same large type.

In all three designs, sub pages show under their parent in smaller and lighter type, and the site tagline sits at the bottom of the screen. The close button sits exactly where the menu button was, in a color that stays readable with every style variation of DigiFlash. Tapping the shaded page next to the side drawer doesn't close it, so use the close button or the Escape key there.

### Which menu the overlay shows

The overlay shows the menu of the Navigation block that opens it. If that block uses the default menu of your site, the overlay uses it too.

### When the overlay opens

The Overlay Visibility setting of the Navigation block decides when the menu button replaces the links. Mobile opens the overlay on screens narrower than 600 pixels, Always uses it on every screen, and Off never shows it.

### Keyboard and screen readers

The overlay is a dialog named Menu. When it opens, focus moves to the close button and the Tab key stays inside the menu. The Escape key closes it and puts focus back on the menu button.

### Changing a design

Each design lives in the Navigation Overlay area of Appearance > Editor, where you can change its colors and type the way you edit your header. Your changes are saved in your site, and a theme update never overwrites them.

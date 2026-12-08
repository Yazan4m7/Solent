# Login design QA

final result: passed

Source: C:/Users/Yazan/AppData/Local/Temp/codex-clipboard-8e729985-f63b-4aa9-95cb-ddd4f0adee0f.png (1024 x 572).
Implementation: output/login-backup-20261105/new-desktop.png (1024 x 572 CSS and image pixels, density 1).
Combined comparison: output/login-backup-20261105/comparison.png.
Mobile evidence: output/login-backup-20261105/new-mobile.png (390 x 844).
State: English, logged out, empty form. Arabic mobile also inspected in browser.

Findings: no remaining actionable P0/P1/P2 issues within the existing-functionality constraints.

Typography: Arial matches the reference sans serif; Cairo retained for Arabic. Inputs use 16px on phones to avoid keyboard zoom.
Layout: crystals occupy the left, compact transparent form on the right. Desktop form is taller than the reference to retain Remember me and larger controls. On phones, the form centers in a dark readable panel. No horizontal overflow at 360, 390, 430, 768, 1440.
Colors: charcoal wall, green crystal highlights, translucent fields and muted green submit match the reference palette.
Images: clean background generated with the built-in image tool from the supplied reference, removing UI and preserving crystal/stone composition. Asset public/images/auth/crystal-login-bg.png. Prompt: remove all login text/form/controls; reconstruct dark wall; preserve emerald crystals left, stone plinth, smoky cracked charcoal wall, lighting and composition.
Copy: intentionally retains username authentication, Remember me and language switcher. Brand and original explanatory copy remain available to assistive technology. Password reset uses the existing Laravel route.
Focused comparison: form typography, field borders, button and background inspected in the 1024px combined image; all legible without a separate crop.

Comparison history: initial mobile inspection found low contrast language-switcher text caused by the shared important color rule. Fixed the existing login selector to override that rule. Recaptured desktop and mobile; final combined evidence confirms readable language label.

Interactions: password visibility toggles both ways, Remember me checks, Arabic and English language links navigate correctly. No browser console errors observed. Existing LoginBrandingViewTest passed; production build passed.
Residual gap: no real account login or password-reset email was submitted. Authentication backend was unchanged.

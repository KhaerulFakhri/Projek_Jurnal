# Setelah extract folder ini

Warning "Unknown at rule @theme / @apply / @custom-variant" di `app.css` sudah dimatikan
lewat `.vscode/settings.json` (CSS validation di-disable khusus untuk workspace ini).

Supaya perubahan ini kebaca oleh VS Code, WAJIB lakukan ini setelah buka foldernya:

1. Pastikan yang di-"Open Folder" adalah folder **Bank Syariah Indonesia** ini
   (bukan subfolder `resources` atau `resources/css`).
2. Tekan `Ctrl+Shift+P` → ketik **Reload Window** → Enter.
3. Buka lagi `resources/css/app.css` → panel Problems harus sudah bersih dari warning
   `css(unknownAtRules)`.

Kalau masih muncul juga setelah reload, kemungkinan ada setting user-level yang menimpa.
Cek: `Ctrl+Shift+P` → **Preferences: Open User Settings (JSON)** → pastikan tidak ada
baris `"css.validate": true` di sana.

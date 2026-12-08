// Pembantu AthleteTrack: chatbot bantuan untuk atlet yang telah log masuk.
// AI asas (pengelasan teks): soalan ditukar kepada vektor TF-IDF, dibandingkan dengan contoh soalan bagi setiap topik
// (cosine similarity), dan topik paling hampir dipilih. Semuanya dikira dalam pelayar: tiada API luar, soalan tidak disimpan.
// Untuk menambah pengetahuan, tambah contoh ayat ("contoh") atau topik baharu dalam TOPIK.
(function () {
  'use strict';

  var HALAMAN = { bayar: ['p-bayar-atlet', 'Buka Pembayaran'], profil: ['p-profil-atlet', 'Buka Profil'], dash: ['p-dash-atlet', 'Buka Dashboard'] };

  var TOPIK = [
    { id: 'salam', tajuk: '', contoh: ['hai', 'hello', 'salam', 'assalamualaikum', 'selamat pagi', 'helo pembantu', 'hi'],
      jawab: 'Hai! Saya boleh membantu anda tentang yuran, resit, latihan, kehadiran, prestasi dan akaun anda.' },
    { id: 'terima', tajuk: '', contoh: ['terima kasih', 'tq', 'thank you', 'okay faham', 'baik terima kasih', 'thanks'],
      jawab: 'Sama-sama! Selamat berlatih.' },
    { id: 'lihat-bukti', tajuk: 'Bagaimana hendak melihat bukti pembayaran?', ke: 'bayar',
      contoh: ['macam mana nak lihat bukti pembayaran', 'nak tengok resit', 'mana bukti bayaran saya', 'lihat resit yang dimuat naik', 'semak resit yang saya hantar', 'view receipt', 'di mana resit saya', 'buka bukti pembayaran', 'lihat semula bukti yang sudah diupload', 'nak tengok balik resit lama'],
      jawab: '1. Buka menu <b>Pembayaran</b>.<br>2. Cari bulan itu dalam jadual <b>Sejarah Pembayaran</b>.<br>3. Tekan <b>Lihat</b> pada lajur Bukti.<br><br>Tanda "–" bermaksud tiada resit dimuat naik untuk bulan itu.' },
    { id: 'muat-naik', tajuk: 'Bagaimana hendak memuat naik resit?', ke: 'bayar',
      contoh: ['macam mana nak muat naik resit', 'cara upload bukti pembayaran', 'nak hantar resit', 'hantar bukti bayaran', 'upload resit', 'muat naik bukti bayaran di mana', 'saya dah bayar macam mana nak hantar resit', 'submit receipt', 'resit nak letak mana', 'lepas transfer nak buat apa dengan resit'],
      jawab: '1. Buka menu <b>Pembayaran</b>.<br>2. Pilih <b>Bulan</b> yang dibayar.<br>3. Tekan <b>Klik untuk memilih fail</b> dan pilih gambar atau PDF resit.<br><br>Status akan bertukar kepada "Menunggu" sehingga admin mengesahkannya.' },
    { id: 'gagal-muat', tajuk: 'Mengapa resit gagal dimuat naik?', ke: 'bayar',
      contoh: ['kenapa gagal muat naik', 'resit tak boleh upload', 'fail ditolak semasa muat naik', 'saiz fail terlalu besar', 'format fail apa yang boleh', 'gambar resit tak boleh masuk', 'upload failed', 'jenis fail resit'],
      jawab: 'Semak dua perkara ini:<br>• Fail mesti <b>JPG, PNG atau PDF</b>.<br>• Saiz tidak melebihi <b>5MB</b>.<br><br>Jika gambar terlalu besar, ambil tangkapan skrin resit dan muat naik tangkapan itu.' },
    { id: 'padam-bukti', tajuk: 'Apa perlu dibuat jika tersalah memuat naik resit?', ke: 'bayar',
      contoh: ['tersalah muat naik resit', 'salah hantar resit', 'nak padam bukti pembayaran', 'nak tukar resit', 'ganti bukti bayaran', 'buang resit yang salah', 'delete receipt', 'resit yang saya upload salah', 'tersilap upload resit', 'silap pilih gambar resit'],
      jawab: '1. Buka menu <b>Pembayaran</b> dan pilih bulan itu.<br>2. Tekan <b>Padam</b> di sebelah "Bukti pembayaran".<br>3. Muat naik resit yang betul dengan segera.<br><br>Resit hanya boleh dipadam semasa status <b>Menunggu</b>.' },
    { id: 'ditolak', tajuk: 'Mengapa bukti pembayaran saya ditolak?', ke: 'bayar',
      contoh: ['kenapa bukti bayaran saya ditolak', 'resit saya kena reject', 'status ditolak', 'pembayaran ditolak admin', 'apa perlu buat kalau resit ditolak', 'payment rejected'],
      jawab: 'Admin menolak bukti jika resit tidak jelas atau maklumatnya tidak sepadan. Buka <b>Pembayaran</b>, pilih bulan itu dan muat naik resit yang betul. Jika masih keliru, hubungi admin kelab.' },
    { id: 'menunggu', tajuk: 'Apakah maksud status Menunggu?', ke: 'bayar',
      contoh: ['apa maksud status menunggu', 'kenapa bayaran belum disahkan', 'berapa lama admin sahkan bayaran', 'bila resit saya akan disahkan', 'status pembayaran masih menunggu', 'pending payment'],
      jawab: '"Menunggu" bermaksud resit anda sudah diterima dan sedang menunggu semakan admin. Anda akan menerima e-mel selepas admin mengesahkan atau menolaknya.' },
    { id: 'cara-bayar', tajuk: 'Bagaimana hendak membayar yuran?', ke: 'bayar',
      contoh: ['macam mana nak bayar yuran', 'nombor akaun bank kelab', 'cara bayar yuran bulanan', 'nak transfer ke akaun mana', 'bayar dekat mana', 'akaun maybank kelab', 'how to pay'],
      jawab: 'Buat pindahan bank ke:<br><b>Maybank 5621-0685-7064</b><br>(Shah Alam Athletics)<br><br>Selepas membuat pembayaran, muat naik resit di menu <b>Pembayaran</b>.' },
    { id: 'yuran-saya', tajuk: 'Adakah yuran saya sudah dibayar?', ke: 'bayar', data: 'yuran',
      contoh: ['yuran saya dah bayar ke belum', 'berapa yuran saya', 'ada tunggakan tak', 'berapa saya kena bayar', 'semak status yuran saya', 'yuran tertunggak saya', 'bila tarikh akhir bayar yuran', 'do i owe any fees', 'saya ada hutang yuran', 'yuran bulan ini berapa', 'belum bayar bulan apa', 'yuran saya', 'yuran'] },
    { id: 'sejarah', tajuk: 'Di manakah sejarah pembayaran?', ke: 'bayar',
      contoh: ['di mana sejarah pembayaran', 'rekod bayaran lama', 'senarai bayaran bulan lepas', 'nak semak bayaran bulan sebelum ini', 'payment history', 'rekod pembayaran dulu', 'bayaran tahun ini'],
      jawab: 'Buka menu <b>Pembayaran</b> dan lihat jadual <b>Sejarah Pembayaran</b> di bahagian bawah.' },
    { id: 'latihan', tajuk: 'Bilakah latihan saya yang seterusnya?', ke: 'dash', data: 'latihan',
      contoh: ['bila latihan saya seterusnya', 'bila training', 'pukul berapa latihan', 'hari apa saya ada latihan', 'jadual latihan saya', 'sesi latihan bila', 'esok ada latihan tak', 'when is my next training'] },
    { id: 'tempat', tajuk: 'Di manakah tempat latihan?',
      contoh: ['latihan di mana', 'tempat latihan', 'lokasi stadium', 'training kat mana', 'alamat kelab', 'where is the training'],
      jawab: 'Latihan diadakan di <b>Kompleks Belia &amp; Sukan Selangor, Shah Alam</b> (Stadium Panasonic). Tempat boleh berubah jika stadium ditutup, jadi semak dengan admin atau jurulatih.' },
    { id: 'hadir-saya', tajuk: 'Berapakah peratus kehadiran saya bulan ini?', ke: 'dash', data: 'hadir',
      contoh: ['berapa kehadiran saya bulan ini', 'peratus kehadiran saya', 'semak kehadiran', 'berapa kali saya hadir', 'my attendance', 'di mana nak tengok kehadiran'] },
    { id: 'hadir-salah', tajuk: 'Apa perlu dibuat jika kehadiran saya salah?',
      contoh: ['kehadiran saya salah', 'saya datang tapi ditanda tidak hadir', 'rekod kehadiran tak betul', 'betulkan kehadiran', 'saya hadir tapi tak direkod', 'attendance is wrong'],
      jawab: 'Kehadiran hanya boleh ditukar oleh admin. Beritahu jurulatih atau admin kelab <b>tarikh latihan</b> yang salah supaya ia boleh dibetulkan.' },
    { id: 'tak-hadir', tajuk: 'Saya tidak dapat menghadiri latihan',
      contoh: ['saya tak dapat datang latihan', 'tak boleh hadir esok', 'nak mohon cuti latihan', 'macam mana nak maklumkan tak hadir', 'ponteng latihan', 'cannot attend training', 'esok tak dapat pergi latihan', 'tak pergi latihan sebab ada exam', 'balik kampung tak dapat latihan'],
      jawab: 'Minta ibu bapa atau penjaga memaklumkan admin atau jurulatih sebelum latihan bermula. Permohonan cuti tidak dibuat melalui sistem ini.' },
    { id: 'prestasi-saya', tajuk: 'Bagaimanakah prestasi saya?', ke: 'dash', data: 'prestasi',
      contoh: ['macam mana prestasi saya', 'prestasi saya meningkat tak', 'keputusan ujian saya', 'masa larian saya berapa', 'acara mana saya paling bagus', 'semak prestasi', 'my performance', 'masa lari 100m saya', 'lompat jauh saya berapa meter'] },
    { id: 'kira-prestasi', tajuk: 'Bagaimanakah peratus prestasi dikira?', ke: 'dash',
      contoh: ['macam mana peratus prestasi dikira', 'apa maksud meningkat peratus', 'apa maksud berbanding purata 3 bulan', 'formula prestasi', 'kenapa prestasi saya menurun', 'cara kira perubahan prestasi'],
      jawab: 'Bacaan terkini dibandingkan dengan <b>purata 3 bulan sebelumnya</b>. Hijau bermaksud meningkat, merah bermaksud menurun. Bagi larian, masa yang lebih rendah adalah lebih baik.' },
    { id: 'lencana', tajuk: 'Bagaimana hendak mendapatkan lencana?', ke: 'dash',
      contoh: ['macam mana nak dapat lencana', 'apa itu lencana pencapaian', 'kenapa lencana saya kelabu', 'syarat lencana', 'badge', 'lencana atlet komited'],
      jawab: '• <b>Kehadiran Sempurna:</b> hadir 100% bulan ini (sekurang-kurangnya 2 sesi)<br>• <b>Atlet Komited:</b> hadir 80% ke atas<br>• <b>Prestasi Meningkat:</b> naik dalam 1 acara<br>• <b>Serba Boleh:</b> naik dalam 3 acara<br>• <b>Yuran Dijelaskan:</b> tiada tunggakan' },
    { id: 'tukar-pass', tajuk: 'Bagaimana hendak menukar kata laluan?', ke: 'profil',
      contoh: ['macam mana nak tukar kata laluan', 'ubah kata laluan', 'change password', 'nak set kata laluan baharu', 'tukar password akaun saya'],
      jawab: '1. Buka <b>Profil</b> dan tekan <b>Kemaskini Profil</b>.<br>2. Isi kata laluan semasa, kata laluan baharu (sekurang-kurangnya 8 aksara) dan pengesahannya.<br>3. Tekan <b>Simpan</b>.' },
    { id: 'lupa-pass', tajuk: 'Saya lupa kata laluan',
      contoh: ['saya lupa kata laluan', 'lupa password', 'tak ingat kata laluan', 'tak boleh log masuk', 'forgot password', 'reset kata laluan'],
      jawab: 'Log keluar, buka halaman <b>Log Masuk</b> dan tekan <b>Lupa kata laluan?</b>. Masukkan e-mel berdaftar anda, dan kata laluan baharu akan dihantar ke e-mel itu. Semak juga folder Spam.' },
    { id: 'profil', tajuk: 'Bagaimana hendak mengemaskini profil?', ke: 'profil',
      contoh: ['macam mana nak kemaskini profil', 'tukar nombor telefon', 'ubah emel', 'tukar nama sekolah', 'update maklumat saya', 'edit profile', 'tukar nombor telefon ibu bapa', 'nama saya salah eja'],
      jawab: 'Buka <b>Profil</b>, tekan <b>Kemaskini Profil</b>, ubah maklumat dan tekan <b>Simpan</b>. No. KP, tarikh lahir, pakej dan sesi hanya boleh ditukar oleh admin.' },
    { id: 'pakej', tajuk: 'Bolehkah saya menukar pakej atau sesi?',
      contoh: ['boleh tukar pakej', 'nak tukar sesi latihan', 'nak tukar ke pakej hari sabtu', 'ubah pakej sukan', 'tukar sesi petang ke malam', 'change package', 'nak berhenti kelab'],
      jawab: 'Pertukaran pakej atau sesi, dan urusan berhenti, dibuat oleh admin. Minta ibu bapa atau penjaga menghubungi admin kelab.' },
    { id: 'status', tajuk: 'Mengapa saya belum berdaftar?',
      contoh: ['kenapa saya belum berdaftar', 'apa maksud atlet baharu', 'bila saya jadi atlet berdaftar', 'status atlet saya', 'kenapa tak boleh masuk dashboard', 'kenapa keluar sila buat pembayaran'],
      jawab: 'Atlet dikira berdaftar selepas memuat naik bukti <b>yuran pendaftaran</b> (yuran bulan pertama + baju-T RM25). Jika bukti itu dipadam atau ditolak, status kembali kepada "Belum Berdaftar" sehingga resit baharu dimuat naik.' },
    { id: 'emel', tajuk: 'Apakah e-mel yang akan saya terima?',
      contoh: ['emel apa yang saya akan terima', 'kenapa dapat emel peringatan', 'tak dapat emel dari sistem', 'notifikasi yuran', 'peringatan bayaran bila', 'email reminder'],
      jawab: 'Anda akan menerima e-mel untuk invois bulanan, peringatan yuran (selepas 5 haribulan jika ada tunggakan), dan keputusan semakan resit. Jika tiada, semak folder Spam dan e-mel dalam <b>Profil</b>.' },
    { id: 'cedera', tajuk: '',
      contoh: ['saya cedera', 'kaki saya sakit', 'sakit semasa latihan', 'terseliuh', 'saya jatuh', 'demam boleh latihan tak', 'lutut sakit', 'injury', 'rasa pening sesak nafas'],
      jawab: '<b>Berhenti berlatih dan beritahu jurulatih serta ibu bapa atau penjaga dengan segera.</b> Jika teruk, seperti sesak nafas, pengsan atau patah tulang, hubungi <b>999</b>. Saya tidak boleh memberi nasihat perubatan.' },
    { id: 'admin', tajuk: 'Bagaimana hendak menghubungi admin?',
      contoh: ['macam mana nak hubungi admin', 'nombor telefon kelab', 'nak cakap dengan admin', 'whatsapp kelab', 'contact admin', 'emel kelab', 'nak buat aduan'],
      jawab: 'Hubungi admin kelab melalui:<br>• WhatsApp: <b>019-202 1220</b><br>• E-mel: <b>athleticsshahalam@gmail.com</b>' },
    { id: 'siapa', tajuk: '',
      contoh: ['siapa awak', 'awak robot ke', 'apa yang awak boleh buat', 'awak ni ai ke', 'what can you do', 'boleh tolong apa'],
      jawab: 'Saya Pembantu AthleteTrack, program AI asas yang memadankan soalan anda dengan topik bantuan sistem. Saya bukan manusia, dan soalan anda tidak disimpan.' }
  ];
  var MULA = ['yuran-saya', 'latihan', 'muat-naik', 'lihat-bukti', 'prestasi-saya'];
  var YAKIN = 0.48, MUNGKIN = 0.2;

  // ── Pemahaman teks ──
  var SINONIM = {
    mcm: 'macam', camne: 'macam mana', camna: 'macam mana', mcmne: 'macam mana', mcmna: 'macam mana', bagaimana: 'macam mana', cara: 'macam mana',
    nk: 'nak', mahu: 'nak', ingin: 'nak', hendak: 'nak', tgk: 'lihat', tengok: 'lihat', semak: 'lihat', check: 'lihat', cek: 'lihat',
    resit: 'bukti', receipt: 'bukti', resitnya: 'bukti', byr: 'bayar', bayaran: 'bayar', pembayaran: 'bayar', dibayar: 'bayar', membayar: 'bayar', payment: 'bayar', pay: 'bayar',
    upload: 'muatnaik', uplod: 'muatnaik', hantar: 'muatnaik', submit: 'muatnaik', delete: 'padam', buang: 'padam', reject: 'ditolak', tolak: 'ditolak', rejected: 'ditolak',
    password: 'katalaluan', pasword: 'katalaluan', pass: 'katalaluan', fee: 'yuran', fees: 'yuran', training: 'latihan', berlatih: 'latihan', train: 'latihan',
    attendance: 'kehadiran', hadir: 'kehadiran', performance: 'prestasi', ubah: 'tukar', change: 'tukar', kemaskini: 'tukar', update: 'tukar', edit: 'tukar',
    sy: 'saya', aku: 'saya', i: 'saya', my: 'saya', x: 'tak', tidak: 'tak', xleh: 'tak boleh', takleh: 'tak boleh', xdapat: 'tak dapat', tkleh: 'tak boleh', blh: 'boleh', leh: 'boleh',
    knp: 'kenapa', napa: 'kenapa', mengapa: 'kenapa', why: 'kenapa', dkt: 'di', kat: 'di', dekat: 'di', dah: 'sudah', dh: 'sudah', bln: 'bulan', brp: 'berapa', email: 'emel', no: 'nombor', fon: 'telefon', phone: 'telefon', badge: 'lencana'
  };
  var ABAI = { yang: 1, ke: 1, tu: 1, ni: 1, la: 1, lah: 1, eh: 1, ya: 1, dan: 1, itu: 1, ini: 1, pun: 1, untuk: 1, the: 1, is: 1, to: 1, a: 1, macam: 1, mana: 1, nak: 1, saya: 1, di: 1, apa: 1, boleh: 1, tolong: 1, siapa: 1, hari: 1, paling: 1, buat: 1, sudah: 1, balik: 1, ada: 1, where: 1, when: 1, what: 1, how: 1, can: 1, see: 1 };

  function perkataan(teks) {
    return teks.toLowerCase().replace(/e-mel/g, 'emel').replace(/[^a-z0-9\s]/g, ' ').replace(/kata\s+laluan/g, 'katalaluan').replace(/muat\s*-?\s*naik/g, 'muatnaik')
      .split(/\s+/).filter(Boolean).map(function (k) { return Object.prototype.hasOwnProperty.call(SINONIM, k) ? SINONIM[k] : k; }).join(' ').split(' ').filter(Boolean);
  }
  // Ciri teks: perkataan penuh, dan kepingan 3 huruf supaya salah ejaan kecil masih difahami.
  function ciri(teks) {
    var c = {};
    perkataan(teks).forEach(function (k) {
      var berat = ABAI[k] ? 0.25 : 1;
      c['w:' + k] = (c['w:' + k] || 0) + berat;
      if (berat === 1 && k.length > 3) {
        var p = '_' + k + '_';
        for (var i = 0; i < p.length - 2; i++) c['g:' + p.substr(i, 3)] = (c['g:' + p.substr(i, 3)] || 0) + 0.35;
      }
    });
    return c;
  }
  var CONTOH = [], IDF = {};
  (function latih() {
    TOPIK.forEach(function (t) { t.contoh.forEach(function (ayat) { CONTOH.push({ topik: t, c: ciri(ayat) }); }); });
    CONTOH.forEach(function (x) { Object.keys(x.c).forEach(function (k) { IDF[k] = (IDF[k] || 0) + 1; }); });
    Object.keys(IDF).forEach(function (k) { IDF[k] = Math.log(1 + CONTOH.length / IDF[k]); });
    CONTOH.forEach(function (x) { x.v = vektor(x.c); });
  })();
  function vektor(c) {
    var v = {}, n = 0, lazim = 1.35 * Math.log(1 + CONTOH.length); // perkataan yang tidak dikenali mengurangkan keyakinan
    Object.keys(c).forEach(function (k) { v[k] = c[k] * (IDF[k] || lazim); n += v[k] * v[k]; });
    n = Math.sqrt(n) || 1;
    Object.keys(v).forEach(function (k) { v[k] /= n; });
    return v;
  }
  // Pulangkan topik mengikut persamaan (0 hingga 1), paling hampir dahulu.
  function kelaskan(teks) {
    var v = vektor(ciri(teks)), skor = {};
    CONTOH.forEach(function (x) {
      var s = 0;
      Object.keys(v).forEach(function (k) { if (x.v[k]) s += v[k] * x.v[k]; });
      if (!(skor[x.topik.id] >= s)) skor[x.topik.id] = s;
    });
    return TOPIK.map(function (t) { return { topik: t, skor: skor[t.id] || 0 }; }).sort(function (a, b) { return b.skor - a.skor; });
  }

  // ── Jawapan daripada data atlet sendiri (API dashboard sedia ada) ──
  var DATA = {
    yuran: function (d) {
      var t = d.invois_tertunggak, i = d.invois_terkini;
      if (t) return (t.status === 'ditolak' ? 'Bukti pembayaran <b>' + esc(t.bulan) + '</b> ditolak. Sila muat naik semula.' : 'Yuran <b>' + esc(t.bulan) + '</b> belum dibayar.') +
        '<br>Jumlah: <b>' + rm2(t.jumlah) + '</b><br>Tarikh akhir: ' + formatTarikh(t.tarikh_akhir) + '<br><br>Semak menu Pembayaran jika ada bulan lain yang tertunggak.';
      return i && i.status === 'menunggu_sahkan' ? 'Resit <b>' + esc(i.bulan) + '</b> sudah diterima dan sedang menunggu pengesahan admin.' : 'Tiada yuran tertunggak. Terima kasih!';
    },
    latihan: function (d) {
      var n = latihanSeterusnya(d.hari, d.atlet.sesi);
      return n === '-' ? 'Jadual latihan anda belum ditetapkan. Sila hubungi admin kelab.' : 'Latihan seterusnya:<br><b>' + esc(n) + '</b><br><br>Pakej anda: ' + esc(d.atlet.pakej) + ' (' + esc(d.hari) + ').';
    },
    hadir: function (d) {
      return d.jumlah_sesi ? 'Kehadiran ' + esc(d.bulan_semasa) + ': <b>' + Math.round(d.hadir / d.jumlah_sesi * 100) + '%</b> (' + d.hadir + ' daripada ' + d.jumlah_sesi + ' sesi direkod).' : 'Belum ada rekod kehadiran untuk ' + esc(d.bulan_semasa) + '.';
    },
    prestasi: function (d) {
      if (!d.prestasi.length) return 'Anda belum mempunyai rekod prestasi. Keputusan akan dipaparkan selepas ujian pertama.';
      return 'Bacaan terkini (' + esc(d.bulan_prestasi) + '):<br>' + d.prestasi.map(function (p) {
        var pc = prestasiPctVal(p.acara, p.sebelum, p.terkini), u = p.acara.indexOf('(saat)') > -1 ? ' s' : ' m';
        return '• ' + esc(p.acara.split(' (')[0]) + ': <b>' + Number(p.terkini).toFixed(2) + u + '</b>' + (pc == null ? '' : Math.abs(pc) < 0.05 ? ' (kekal)' : pc > 0 ? ' (naik ' + pc.toFixed(1) + '%)' : ' (turun ' + Math.abs(pc).toFixed(1) + '%)');
      }).join('<br>') + '<br><br>Perubahan dikira berbanding purata 3 bulan sebelumnya.';
    }
  };

  // ── Paparan ──
  var IKON = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-8 8H4l2-3.2A8 8 0 1 1 21 12z"/><path d="M9 12h.01M13 12h.01M17 12h.01"/></svg>';
  var gaya = document.createElement('style');
  gaya.textContent =
    '#pembantu{display:none;}' +
    'body:has(#p-dash-atlet.active,#p-profil-atlet.active,#p-bayar-atlet.active,#p-invois.active) #pembantu{display:block;}' +
    '.pb-butang{position:fixed;right:20px;bottom:20px;width:58px;height:58px;border:0;border-radius:50%;background:var(--pri);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 8px 22px rgba(43,48,56,.35);z-index:440;}' +
    '.pb-butang:focus-visible,.pb-kotak button:focus-visible{outline:3px solid var(--ink);outline-offset:2px;}' +
    '.pb-kotak{position:fixed;right:20px;bottom:90px;width:360px;max-width:calc(100vw - 24px);height:500px;max-height:calc(100vh - 120px);background:var(--surface);border:1px solid var(--border);border-radius:6px;box-shadow:0 18px 44px rgba(43,48,56,.3);display:flex;flex-direction:column;overflow:hidden;z-index:440;}' +
    '.pb-kotak[hidden]{display:none;}' +
    '.pb-hd{background:linear-gradient(105deg,var(--ink) 0 76%,var(--pri) 76% 82%,var(--ink) 82% 86%,var(--pri) 86%);color:#fff;padding:12px 14px;display:flex;justify-content:space-between;align-items:center;}' +
    '.pb-hd b{display:block;font-family:var(--font-display);font-style:italic;font-weight:900;font-size:20px;line-height:1.1;text-transform:uppercase;}' +
    '.pb-hd button{background:none;border:0;color:#fff;font-size:18px;cursor:pointer;padding:4px 8px;}' +
    '.pb-isi{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:var(--bg);}' +
    '.pb-m{max-width:88%;padding:9px 12px;border-radius:6px;font-size:14px;line-height:1.5;overflow-wrap:anywhere;}' +
    '.pb-m.bot{background:var(--surface);border:1px solid var(--border);align-self:flex-start;}.pb-m.saya{background:var(--ink);color:#fff;align-self:flex-end;}' +
    '.pb-pilih{display:flex;flex-wrap:wrap;gap:6px;}' +
    '.pb-pilih button{border:1px solid var(--pri);background:var(--surface);color:var(--pri-d);border-radius:16px;padding:6px 12px;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer;text-align:left;}.pb-pilih button.ke{background:var(--pri);color:#fff;}' +
    '.pb-ft{display:flex;gap:8px;padding:10px;border-top:1px solid var(--border);}.pb-ft .inp{flex:1;min-width:0;}' +
    '@media print{#pembantu{display:none!important;}}' +
    '@media screen and (max-width:760px){.pb-butang{right:14px;bottom:14px;}.pb-kotak{right:12px;bottom:82px;height:min(500px,calc(100vh - 150px));}}';
  document.head.appendChild(gaya);

  var akar = document.createElement('div');
  akar.id = 'pembantu';
  akar.innerHTML = '<div class="pb-kotak" role="dialog" aria-label="Pembantu AthleteTrack" hidden><div class="pb-hd"><div><b>Pembantu AthleteTrack</b></div><button type="button" aria-label="Tutup">✕</button></div>' +
    '<div class="pb-isi" aria-live="polite"></div><form class="pb-ft"><input class="inp" type="text" maxlength="200" autocomplete="off" placeholder="Taip soalan anda..." aria-label="Soalan"><button class="btn btn-primary" type="submit">Hantar</button></form></div>' +
    '<button type="button" class="pb-butang" aria-label="Buka pembantu">' + IKON + '</button>';
  document.body.appendChild(akar);
  var kotak = akar.querySelector('.pb-kotak'), isi = akar.querySelector('.pb-isi'), input = akar.querySelector('input'), butang = akar.querySelector('.pb-butang');

  function mesej(kelas, html, teks) {
    var m = document.createElement('div');
    m.className = 'pb-m ' + kelas;
    if (teks != null) m.textContent = teks; else m.innerHTML = html;
    isi.appendChild(m);
    isi.scrollTop = isi.scrollHeight;
    return m;
  }
  function pilihan(senarai) {
    var p = document.createElement('div');
    p.className = 'pb-pilih';
    senarai.forEach(function (x) {
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = x.teks;
      if (x.ke) b.className = 'ke';
      b.onclick = x.buat;
      p.appendChild(b);
    });
    isi.appendChild(p);
    isi.scrollTop = isi.scrollHeight;
  }
  function soalanTopik(senarai) {
    return senarai.map(function (t) { return { teks: t.tajuk, buat: function () { mesej('saya', '', t.tajuk); jawabTopik(t); } }; });
  }
  function topikMula() { return MULA.map(function (id) { return TOPIK.find(function (t) { return t.id === id; }); }); }

  async function jawabTopik(t) {
    var html = t.jawab;
    if (t.data) {
      var m = mesej('bot', 'Sila tunggu sebentar...');
      try { html = DATA[t.data]((await api('api/dashboard-atlet.php')).data); }
      catch (e) { console.error(e); html = 'Maaf, maklumat anda tidak dapat dibaca sekarang. Sila cuba lagi.'; }
      m.innerHTML = html;
      isi.scrollTop = isi.scrollHeight;
    } else mesej('bot', html);
    if (t.ke === 'bayar' && SESI && SESI.invois_daftar) mesej('bot', 'Menu Pembayaran dibuka selepas yuran pendaftaran dibayar. Buat masa ini, muat naik resit terus di halaman <b>Invois Anda</b>.');
    // Atlet yang belum membayar yuran pendaftaran kekal di halaman invois, jadi pautan halaman tidak diberi.
    if (t.ke && !(SESI && SESI.invois_daftar)) pilihan([{ teks: HALAMAN[t.ke][1], ke: true, buat: function () { go(HALAMAN[t.ke][0]); togol(false); } }]);
    else if (t.id === 'salam') pilihan(soalanTopik(topikMula()));
  }
  function tanya(teks) {
    mesej('saya', '', teks);
    var h = kelaskan(teks);
    if (h[0].skor >= YAKIN) return jawabTopik(h[0].topik);
    var dekat = h.filter(function (x) { return x.skor >= MUNGKIN && x.topik.tajuk; }).slice(0, 3).map(function (x) { return x.topik; });
    if (dekat.length) { mesej('bot', 'Adakah anda maksudkan:'); pilihan(soalanTopik(dekat)); return; }
    mesej('bot', 'Maaf, saya tidak pasti. Saya hanya boleh menjawab soalan tentang AthleteTrack. Sila pilih soalan di bawah atau hubungi admin kelab.');
    pilihan(soalanTopik(topikMula().concat(TOPIK.filter(function (t) { return t.id === 'admin'; }))));
  }
  function togol(buka) {
    kotak.hidden = !buka;
    butang.setAttribute('aria-expanded', String(buka));
    if (!buka) return;
    if (!isi.children.length) {
      mesej('bot', 'Hai! Ada apa-apa yang boleh saya bantu? Taip soalan anda atau pilih soalan di bawah.');
      pilihan(soalanTopik(topikMula()));
    }
    if (window.innerWidth > 760) input.focus();
  }
  butang.onclick = function () { togol(kotak.hidden); };
  akar.querySelector('.pb-hd button').onclick = function () { togol(false); butang.focus(); };
  akar.addEventListener('keydown', function (e) { if (e.key === 'Escape') togol(false); });
  akar.querySelector('form').onsubmit = function (e) {
    e.preventDefault();
    var teks = input.value.trim();
    input.value = '';
    if (teks) tanya(teks);
  };
  window.PembantuAthleteTrack = { kelaskan: kelaskan, YAKIN: YAKIN, MUNGKIN: MUNGKIN };
})();

#!/usr/bin/env python3
"""Build the 11 December 2026 UGM-KAGAMA news set (EN + ID)."""
from __future__ import annotations

import json
from pathlib import Path

OUT = Path(__file__).resolve().parent / "news-pr-2026-12-11.json"


def tag(group: str, name: str, slug: str | None = None) -> dict:
    return {"group": group, "name": name, "slug": f"{group}-{(slug or name).lower().replace(' ', '-').replace('&', 'and')}"}


def item(
    slug: str,
    title: str,
    date: str,
    excerpt: str,
    category: tuple[str, str],
    tags: list[dict],
    content: str,
    source: str,
    language: str,
    reading: int = 4,
) -> dict:
    return {
        "slug": slug,
        "title": title,
        "date": date,
        "excerpt": excerpt,
        "content": content,
        "category": {"name": category[0], "slug": category[1]},
        "tags": tags,
        "featured_image": "",
        "image_alt": "",
        "source_url": source,
        "reading_time": reading,
        "language": language,
    }


naraga_en = """
<p><strong>Yogyakarta, 11 December 2026</strong> – A geospatial AI platform developed at Universitas Gadjah Mada has helped turn one of Indonesia’s largest 3D mapping projects from a three-year manual job into a task measured in months.</p>
<p>NARAGA — Nusantara AI for Real-time Analytics and Geospatial Applications — was developed by Ruli Andaru of the Department of Geodesy, Faculty of Engineering. The platform combines cloud processing with several AI applications for building detection, land-cover classification, point-cloud processing, and 3D city reconstruction. Ruli received the Kagama Gold award at the UGM–KAGAMA AI Impact Forum &amp; Awards 2026 on 11 December.</p>
<h2>Jakarta: 2.5 million buildings, 11 months</h2>
<p>The project that drove the work was a 3D map of Jakarta covering about 65,000 hectares, 2.5 million buildings, and roughly 1,000 kilometres of roads. A conventional approach was estimated to need 300 operators over three years; the contract allowed 11 months.</p>
<p>To meet that timetable, the team built DREAM 3D (Digital Reconstruction, Editing, and Modeling 3D City). Using point-cloud data, it reconstructs buildings automatically and preserves roof-level detail that users can inspect in a web-based city map. The team says all Jakarta houses could be modelled in under six months with fewer than 100 operators, with road modelling also completed much faster.</p>
<p>Ruli explained that imported software often struggles with Indonesian cities because building shapes and roofs are highly irregular. “The character of the buildings is very irregular, so software developed abroad is not necessarily suitable for Indonesia,” he said during the forum.</p>
<h2>From property tax to palm trees</h2>
<p>The same platform is being used to update local government data. In Bontang, East Kalimantan, building records had gone almost 15 years without a full update, leaving physical changes outside the property-tax database. Drone photos and the CASCADE-3D application help officers identify buildings and compare the results with older records, rather than drawing every boundary by hand.</p>
<p>In South Sulawesi, NARAGA has been used to map land cover, with each class shown in a different colour. In an oil-palm estate in East Kalimantan, the system identified individual trees from aerial imagery, allowing users to see the distribution of plants within the estate.</p>
<h2>Why it matters</h2>
<ul>
<li>Clearer land records can reduce disputes over land rights.</li>
<li>Property taxes can be calculated from buildings that actually exist.</li>
<li>Risk maps and evacuation routes can follow changes in the urban layout.</li>
<li>Assistance can be targeted using current data on homes and land.</li>
<li>Green space and water-absorption areas can be monitored before problems grow.</li>
<li>New spatial data can reveal economic opportunities.</li>
</ul>
<p><em>Sources: <a href="https://jogja.suara.com/read/2026/12/11/184535/dosen-ugm-kembangkan-naraga-ai-yang-bisa-petakan-25-juta-bangunan-jakarta-dengan-cepat-dan-akurat">SuaraJogja</a>; <a href="https://teknologi.bisnis.com/read/20261211/84/2028980/cara-unik-peneliti-ugm-naraga-petakan-bangunan-hingga-pohon-sawit-dengan-ai">Bisnis.com</a>.</em></p>
"""

naraga_id = """
<p><strong>Yogyakarta, 11 Desember 2026</strong> – Platform AI geospasial yang dikembangkan di Universitas Gadjah Mada membantu mengubah salah satu proyek pemetaan 3D terbesar di Indonesia dari pekerjaan manual tiga tahun menjadi hitungan bulan.</p>
<p>NARAGA — Nusantara AI for Real-time Analytics and Geospatial Applications — dikembangkan oleh Ruli Andaru dari Departemen Teknik Geodesi, Fakultas Teknik. Platform ini menggabungkan pemrosesan cloud dengan sejumlah aplikasi AI untuk deteksi bangunan, klasifikasi tutupan lahan, pemrosesan point cloud, dan rekonstruksi kota 3D. Ruli meraih penghargaan Kagama Gold dalam UGM–KAGAMA AI Impact Forum &amp; Awards 2026 pada 11 Desember.</p>
<h2>Jakarta: 2,5 juta bangunan, 11 bulan</h2>
<p>Proyek yang mendorong pengembangan ini adalah peta 3D Jakarta seluas sekitar 65.000 hektare, mencakup 2,5 juta bangunan dan sekitar 1.000 kilometer jalan. Cara konvensional diperkirakan membutuhkan 300 operator selama tiga tahun, sementara kontrak hanya menyediakan 11 bulan.</p>
<p>Untuk memenuhi tenggat itu, tim membangun DREAM 3D (Digital Reconstruction, Editing, and Modeling 3D City). Dengan data point cloud, aplikasi ini merekonstruksi bangunan secara otomatis dan mempertahankan detail atap yang dapat dilihat pengguna dalam peta kota berbasis web. Tim menyebut seluruh rumah di Jakarta dapat dimodelkan dalam waktu kurang dari enam bulan dengan kurang dari 100 operator; pemodelan jalan juga jauh lebih cepat.</p>
<p>Ruli menjelaskan bahwa perangkat lunak dari luar negeri sering kali kurang cocok untuk kota di Indonesia karena bentuk dan atap bangunan sangat tidak teratur. “Karakter bangunannya juga tidak teratur sehingga perangkat lunak yang dikembangkan di luar negeri belum tentu cocok diterapkan di Indonesia,” ujarnya dalam forum.</p>
<h2>Dari pajak properti hingga pohon sawit</h2>
<p>Platform yang sama dimanfaatkan untuk memperbarui data pemerintah daerah. Di Bontang, Kalimantan Timur, data bangunan hampir 15 tahun tidak diperbarui sehingga perubahan fisik belum seluruhnya tercatat dalam basis data pajak bumi dan bangunan. Foto drone dan aplikasi CASCADE-3D membantu petugas mengenali bangunan dan membandingkannya dengan catatan lama, tanpa harus menggambar setiap batas secara manual.</p>
<p>Di Sulawesi Selatan, NARAGA digunakan untuk memetakan tutupan lahan, dengan setiap kelas ditampilkan dalam warna berbeda. Di perkebunan sawit Kalimantan Timur, sistem menandai pohon satu per satu dari citra udara sehingga sebaran tanaman dalam kebun dapat dilihat.</p>
<h2>Mengapa penting</h2>
<ul>
<li>Data tanah yang lebih jelas dapat mengurangi sengketa hak atas tanah.</li>
<li>Pajak properti dapat dihitung dari bangunan yang benar-benar ada.</li>
<li>Peta risiko dan jalur evakuasi dapat mengikuti perubahan tata letak kota.</li>
<li>Bantuan dapat lebih tepat sasaran karena rumah dan lahan terdata.</li>
<li>Ruang hijau dan daerah resapan dapat dipantau sebelum masalah membesar.</li>
<li>Data spasial terbaru dapat menunjukkan peluang ekonomi.</li>
</ul>
<p><em>Sumber: <a href="https://jogja.suara.com/read/2026/12/11/184535/dosen-ugm-kembangkan-naraga-ai-yang-bisa-petakan-25-juta-bangunan-jakarta-dengan-cepat-dan-akurat">SuaraJogja</a>; <a href="https://teknologi.bisnis.com/read/20261211/84/2028980/cara-unik-peneliti-ugm-naraga-petakan-bangunan-hingga-pohon-sawit-dengan-ai">Bisnis.com</a>.</em></p>
"""

awards_en = """
<p><strong>Yogyakarta, 11 December 2026</strong> – Universitas Gadjah Mada and the UGM Alumni Association (KAGAMA) closed the UGM–KAGAMA AI Impact Forum &amp; Awards 2026 by recognising three applied AI innovations from across the university.</p>
<p>The forum brought academics, industry leaders, and policymakers together around a shared question: how to move AI from experimentation to measurable public and economic impact. Rector Ova Emilia said collaboration between academia and industry is needed for AI to solve real problems, while KAGAMA AI chair Ajar Edi warned that adoption without a clear impact goal can leave the expected economic benefits unrealised.</p>
<h2>The three award recipients</h2>
<p><strong>Kagama Bronze — FK-KMK UGM.</strong> A team from the Faculty of Medicine, Public Health and Nursing developed a smartphone-based AI application for independent cataract screening. The tool detects and assesses the degree of lens opacity from a photograph of the eye.</p>
<p><strong>Kagama Silver — Faculty of Agricultural Technology.</strong> The Sipasi 2.0 decision-support system applies in-context grounded AI to irrigation management, using a Balinese irrigation area as its case study. The assistant helps officers interpret water data and make allocation decisions.</p>
<p><strong>Kagama Gold — Ruli Andaru, Faculty of Engineering.</strong> The NARAGA geospatial AI platform, including DREAM 3D, CASCADE-3D, and related tools, automates 3D mapping and digital twins for cities and regions. The jury highlighted its potential to support large-scale spatial data work, including property-tax and land-record updates.</p>
<h2>How the jury decided</h2>
<p>The assessment involved nine judges from faculties, industry, and KAGAMA, chaired by Mardhani Riasetiawan, head of UGM’s Bureau of Digital Transformation. Five criteria were used: novelty and innovation; impact on society, industry, and policy; implementation and adoption; scientific publication, intellectual property, patents, and professional recognition; and sustainability or further development potential.</p>
<p>The judges also interviewed shortlisted teams to check that claimed impacts were supported by measurable evidence. Mardhani said the process was kept simple so applicants would not be burdened by administration, while still allowing the jury to verify the substance of each claim.</p>
<p>The forum was also a call to keep the work moving after the awards. Organisers argued that the strongest innovations should move into wider deployment through collaboration, with society as the main beneficiary.</p>
<p><em>Source: <a href="https://jogja.suara.com/read/2026/12/11/161344/ugm-umumkan-tiga-inovasi-ai-terbaik-ada-aplikasi-deteksi-katarak-hingga-pemetaan-3d-kota">SuaraJogja</a>.</em></p>
"""

awards_id = """
<p><strong>Yogyakarta, 11 Desember 2026</strong> – Universitas Gadjah Mada dan Keluarga Alumni UGM (KAGAMA) menutup UGM–KAGAMA AI Impact Forum &amp; Awards 2026 dengan memberi penghargaan kepada tiga inovasi AI terapan dari berbagai fakultas.</p>
<p>Forum ini mempertemukan akademisi, pemimpin industri, dan pembuat kebijakan untuk membahas bagaimana AI bergerak dari eksperimen menuju dampak publik dan ekonomi yang terukur. Rektor UGM Ova Emilia menegaskan kolaborasi akademisi–industri diperlukan agar AI menyelesaikan persoalan nyata. Ketua KAGAMA AI Ajar Edi mengingatkan bahwa adopsi tanpa tujuan dampak yang jelas bisa membuat manfaat ekonomi tidak maksimal.</p>
<h2>Tiga penerima penghargaan</h2>
<p><strong>Kagama Bronze — FK-KMK UGM.</strong> Tim dari Fakultas Kedokteran, Kesehatan Masyarakat, dan Keperawatan mengembangkan aplikasi AI berbasis ponsel untuk penapisan katarak mandiri. Aplikasi mendeteksi dan menilai derajat kekeruhan lensa dari foto mata.</p>
<p><strong>Kagama Silver — Fakultas Teknologi Pertanian.</strong> Sistem pendukung keputusan Sipasi 2.0 menerapkan in-context grounded AI untuk pengelolaan irigasi, dengan daerah irigasi di Bali sebagai studi kasus. Asisten ini membantu petugas membaca data air dan menentukan pembagiannya.</p>
<p><strong>Kagama Gold — Ruli Andaru, Fakultas Teknik.</strong> Platform AI geospasial NARAGA, termasuk DREAM 3D, CASCADE-3D, dan perangkat terkait, mengotomatiskan pemetaan 3D serta digital twin kota dan kawasan. Dewan juri menyoroti potensinya untuk mendukung pekerjaan data spasial berskala besar, termasuk pembaruan pajak properti dan data tanah.</p>
<h2>Cara juri menilai</h2>
<p>Penilaian melibatkan sembilan juri dari fakultas, industri, dan KAGAMA, dipimpin Mardhani Riasetiawan, Kepala Biro Transformasi Digital UGM. Lima kriteria digunakan: kebaruan dan inovasi; dampak bagi masyarakat, industri, dan kebijakan; implementasi dan adopsi; publikasi ilmiah, kekayaan intelektual, paten, dan pengakuan profesional; serta keberlanjutan dan potensi pengembangan.</p>
<p>Juri juga mewawancarai tim yang masuk seleksi untuk memastikan klaim dampak didukung bukti yang terukur. Mardhani menyebut proses penjaringan sengaja dibuat sederhana agar tidak membebani pengusul, tetapi tetap memungkinkan juri memeriksa substansi setiap klaim.</p>
<p>Forum ini juga menjadi ajakan agar karya terbaik tidak berhenti di penghargaan. Penyelenggara mendorong kolaborasi untuk membawa inovasi ke penerapan yang lebih luas, dengan masyarakat sebagai penerima manfaat utama.</p>
<p><em>Sumber: <a href="https://jogja.suara.com/read/2026/12/11/161344/ugm-umumkan-tiga-inovasi-ai-terbaik-ada-aplikasi-deteksi-katarak-hingga-pemetaan-3d-kota">SuaraJogja</a>.</em></p>
"""

cataract_en = """
<p><strong>Yogyakarta, 11 December 2026</strong> – A research team at Universitas Gadjah Mada has developed an AI application that can flag signs of cataract from a photograph of the eye taken with a mobile phone camera. The tool is designed as an early screening aid for areas with limited access to ophthalmologists.</p>
<p>The application was presented by dr. Indra Tri Mahayana, who leads the team, at the UGM–KAGAMA AI Impact Forum &amp; Awards 2026. “What matters is that it is useful for patients,” he said, describing a tool intended to help health workers decide who should be examined further.</p>
<h2>How the screening works</h2>
<p>The app focuses on the pupil, the area where the lens is visible. A health worker takes a close photograph of the front of the eye and uploads it through a browser link that can be shared via WhatsApp; the image can be processed from a phone or laptop.</p>
<p>A YOLOv10 model marks the pupil boundary. OpenCV then measures the red, green, and blue components inside that area, and a classification model returns one of two screening results: a normal lens or a lens with indications of cataract. The workflow uses 80 normal-lens photographs and 80 cataract photographs, labelled by ophthalmologists, to train, validate, and test the model.</p>
<p>The researchers tested the application with health workers in North Maluku and West Halmahera, including at RSUD dr. H. Chasan Boesoirie in Ternate and RSUD Jailolo. A mobile camera and examination light were used to capture images during community screening.</p>
<h2>Screening, not diagnosis</h2>
<p>The result on screen is an initial assessment. A cataract diagnosis still requires an examination by a doctor. The value of the tool is in extending the reach of screening: health workers can identify people who need follow-up without immediately requiring a specialist at the point of contact.</p>
<p>The team’s approach reflects a wider pattern at UGM: building AI around a specific front-line workflow, using locally collected data, and keeping the final clinical judgement with trained professionals.</p>
<p><em>Source: <a href="https://teknologi.bisnis.com/read/20261211/84/2028988/peneliti-ugm-punya-solusi-ai-yang-mampu-deteksi-katarak-lewat-kamera-hp">Bisnis.com</a>.</em></p>
"""

cataract_id = """
<p><strong>Yogyakarta, 11 Desember 2026</strong> – Tim peneliti Universitas Gadjah Mada mengembangkan aplikasi AI yang dapat menandai tanda katarak dari foto mata menggunakan kamera ponsel. Alat ini dirancang sebagai bantuan penapisan awal di wilayah dengan akses terbatas ke dokter spesialis mata.</p>
<p>Aplikasi dipaparkan oleh dr. Indra Tri Mahayana, ketua tim, dalam UGM–KAGAMA AI Impact Forum &amp; Awards 2026. “Yang penting pemanfaatannya berguna untuk pasien,” ujarnya, menjelaskan alat yang membantu petugas kesehatan menentukan siapa yang perlu diperiksa lebih lanjut.</p>
<h2>Cara kerja penapisan</h2>
<p>Aplikasi membaca area pupil, tempat lensa mata terlihat. Petugas mengambil foto dekat bagian depan mata dan mengunggahnya melalui tautan peramban yang dapat dibagikan lewat WhatsApp; gambar bisa diproses dari ponsel atau laptop.</p>
<p>Model YOLOv10 menandai batas pupil. OpenCV kemudian mengukur komponen merah, hijau, dan biru di area tersebut, lalu model klasifikasi menampilkan salah satu dari dua hasil penapisan: lensa normal atau lensa yang terindikasi katarak. Alur kerja ini menggunakan 80 foto lensa normal dan 80 foto katarak yang diberi label oleh dokter spesialis mata untuk melatih, memvalidasi, dan menguji model.</p>
<p>Tim menguji aplikasi bersama petugas kesehatan di Maluku Utara dan Halmahera Barat, termasuk di RSUD dr. H. Chasan Boesoirie, Ternate, dan RSUD Jailolo. Kamera ponsel dan lampu pemeriksaan digunakan untuk mengambil gambar saat bakti sosial.</p>
<h2>Penapisan, bukan diagnosis</h2>
<p>Hasil di layar adalah penilaian awal. Diagnosis katarak tetap memerlukan pemeriksaan dokter. Nilai alat ini terletak pada perluasan jangkauan penapisan: petugas dapat mengenali warga yang perlu ditindaklanjuti tanpa harus langsung menghadirkan spesialis di titik layanan.</p>
<p>Pendekatan tim mencerminkan pola yang lebih luas di UGM: membangun AI di sekitar alur kerja petugas di lapangan, memakai data yang dikumpulkan secara lokal, dan menempatkan keputusan klinis akhir pada tenaga profesional.</p>
<p><em>Sumber: <a href="https://teknologi.bisnis.com/read/20261211/84/2028988/peneliti-ugm-punya-solusi-ai-yang-mampu-deteksi-katarak-lewat-kamera-hp">Bisnis.com</a>.</em></p>
"""

irrigation_en = """
<p><strong>Yogyakarta, 11 December 2026</strong> – Universitas Gadjah Mada has developed an AI assistant to help irrigation officers in Oransbari, West Papua, read water-supply data before deciding how to distribute water to farmland.</p>
<p>The AI Hydro-Assistant is part of SIPASI 2.0, the irrigation-management system developed by the Centre for Irrigation and Agriculture Modernisation at the Faculty of Agricultural Technology, together with the West Papua River Basin Office. The assistant was presented at the UGM–KAGAMA AI Impact Forum &amp; Awards 2026 by researcher Ansita Gupitakingkin Pradipta.</p>
<h2>From dashboards to plain-language answers</h2>
<p>SIPASI already shows river discharge and crop water demand on a dashboard. The difficulty is that a screen full of charts and numbers can be hard to translate into an operational decision in the field. The AI assistant lets officers ask questions about the indicators and receive an explanation grounded in the current irrigation area.</p>
<p>Data comes from automatic weather stations, water-level sensors, and CCTV at the weir. Water-level readings are converted into discharge. When an officer asks a question, the system includes relevant field data — the irrigation network, cropping plan, and calculated water demand — in the instructions to the language model. The team calls this approach in-context grounded AI: the answer is tied to the area being monitored, not to generic advice.</p>
<p>One example is the Factor K indicator. A value of 0.80 means available water covers 80% of crop demand; in that situation, an officer may consider rotational distribution. The assistant can explain what the number means and help the officer weigh the options, while the decision remains with the officer who knows the canals.</p>
<h2>Training the people who run the system</h2>
<p>In November 2026, the UGM team trained staff from the West Papua River Basin Office and irrigation operation-and-maintenance officers to read monitoring results, report field conditions digitally, and ask questions through the assistant.</p>
<p>The project shows how AI can support a public service without replacing the judgement of the people who operate it. Its value is measured in clearer decisions about a shared resource: how much water is available, where it is needed, and how to share it fairly.</p>
<p><em>Source: <a href="https://teknologi.bisnis.com/read/20261211/84/2028909/ugm-kembangkan-asisten-ai-untuk-bantu-petugas-irigasi-di-papua-barat">Bisnis.com</a>.</em></p>
"""

irrigation_id = """
<p><strong>Yogyakarta, 11 Desember 2026</strong> – Universitas Gadjah Mada mengembangkan asisten AI untuk membantu petugas irigasi di Oransbari, Papua Barat, membaca data pasokan air sebelum menentukan pembagiannya ke lahan pertanian.</p>
<p>AI Hydro-Assistant merupakan bagian dari SIPASI 2.0, sistem pengelolaan irigasi yang dikembangkan Pusat Kajian Modernisasi Irigasi dan Pertanian, Fakultas Teknologi Pertanian UGM, bersama Balai Wilayah Sungai Papua Barat. Asisten ini dipaparkan dalam UGM–KAGAMA AI Impact Forum &amp; Awards 2026 oleh peneliti Ansita Gupitakingkin Pradipta.</p>
<h2>Dari dasbor ke jawaban yang mudah dipahami</h2>
<p>SIPASI sudah menampilkan debit sungai dan kebutuhan air tanaman di dasbor. Persoalannya, layar yang penuh grafik dan angka bisa sulit diterjemahkan menjadi keputusan operasional di lapangan. Asisten AI memungkinkan petugas mengajukan pertanyaan tentang indikator dan memperoleh penjelasan yang mengacu pada daerah irigasi yang sedang dipantau.</p>
<p>Data berasal dari stasiun cuaca otomatis, sensor tinggi muka air, dan CCTV di bendung. Pembacaan tinggi muka air dikonversi menjadi debit. Saat petugas bertanya, sistem menyertakan data lapangan yang relevan — jaringan irigasi, rencana tata tanam, dan perhitungan kebutuhan air — dalam instruksi kepada model bahasa. Tim menyebut pendekatan ini in-context grounded AI: jawaban terikat pada kawasan yang dipantau, bukan saran umum.</p>
<p>Salah satu contohnya indikator Faktor K. Nilai 0,80 berarti air yang tersedia memenuhi 80% kebutuhan tanaman; dalam kondisi itu petugas dapat mempertimbangkan pembagian bergilir. Asisten dapat menjelaskan arti angka tersebut dan membantu petugas menimbang pilihan, sementara keputusan tetap berada pada petugas yang memahami kondisi saluran.</p>
<h2>Melatih orang yang menjalankan sistem</h2>
<p>Pada November 2026, tim UGM melatih staf Balai Wilayah Sungai Papua Barat serta petugas operasi dan pemeliharaan irigasi untuk membaca hasil pemantauan, melaporkan kondisi lapangan secara digital, dan bertanya melalui asisten.</p>
<p>Proyek ini menunjukkan bagaimana AI dapat mendukung layanan publik tanpa menggantikan pertimbangan orang yang mengoperasikannya. Nilainya diukur dari keputusan yang lebih jelas tentang sumber daya bersama: berapa air yang tersedia, di mana dibutuhkan, dan bagaimana membaginya secara adil.</p>
<p><em>Sumber: <a href="https://teknologi.bisnis.com/read/20261211/84/2028909/ugm-kembangkan-asisten-ai-untuk-bantu-petugas-irigasi-di-papua-barat">Bisnis.com</a>.</em></p>
"""

kagama_en = """
<p><strong>Yogyakarta, 11 December 2026</strong> – KAGAMA AI, the artificial-intelligence community of UGM alumni, says it wants to move from individual innovations to a connected ecosystem involving academics, government, and industry.</p>
<p>The commitment was outlined at the UGM–KAGAMA AI Impact Forum &amp; Awards 2026 by KAGAMA AI chair Ajar Edi. He said the starting point was a message from the UGM Rector at the community’s inauguration in Jakarta about a year earlier: alumni working in AI should help place UGM at the front of regional AI development.</p>
<p>KAGAMA AI has since developed an annual conference on ethics and current AI developments, as well as the Kagama AI Award. The award was designed to bring local innovations into one network rather than leaving them scattered across faculties and teams.</p>
<h2>Industry, academia, and public impact</h2>
<p>Ajar said the ecosystem is being strengthened through partnerships with industry. He pointed to the AI Center built with Indosat and NVIDIA as an example of how a university can work with technology companies on AI infrastructure and talent. He also described meeting executives who have the budget to adopt AI but have not yet defined the economic impact they want; academic expertise can help identify the most important problems and the right use cases.</p>
<p>“We know friends have created many AI solutions, but we will try to build them together within the KAGAMA AI ecosystem so they have more impact,” Ajar said.</p>
<p>The forum also highlighted the scale of the opportunity. The Indonesian government has targeted an AI-driven economy worth US$360–400 billion by 2030, with AI adoption by small businesses potentially contributing around Rp910 trillion and supporting about 510,000 new jobs. Those figures were cited in the discussion as context for why adoption needs to be paired with capability and measurable outcomes.</p>
<h2>A showcase, not just an award</h2>
<p>KAGAMA AI hopes the AI Center at UGM can become a showcase for successful AI use cases from UGM researchers and students. The aim is a loop: visible results attract industry questions, industry collaboration strengthens research, and stronger research gives students more opportunities to work on real problems.</p>
<p>The forum ended with a call to keep the best work moving after the awards — through collaboration, closer contact with real problems, and a clear focus on society as the ultimate beneficiary.</p>
<p><em>Source: <a href="https://teknologi.bisnis.com/read/20261211/84/2028904/kagama-ai-ingin-terlibat-lebih-intens-bangun-ekosistem-ai-terpadu-dan-berdampak">Bisnis.com</a>.</em></p>
"""

kagama_id = """
<p><strong>Yogyakarta, 11 Desember 2026</strong> – KAGAMA AI, komunitas alumni UGM di bidang kecerdasan artifisial, ingin bergerak dari inovasi yang terpisah-pisah menuju ekosistem yang terhubung antara akademisi, pemerintah, dan industri.</p>
<p>Komitmen itu disampaikan dalam UGM–KAGAMA AI Impact Forum &amp; Awards 2026 oleh Ketua KAGAMA AI Ajar Edi. Ia menyebut titik awalnya adalah pesan Rektor UGM saat pelantikan komunitas di Jakarta sekitar setahun sebelumnya: alumni yang bekerja di bidang AI perlu membantu menempatkan UGM di garis depan pengembangan AI regional.</p>
<p>Sejak itu, KAGAMA AI menyusun konferensi tahunan tentang etika dan perkembangan AI terkini, serta Kagama AI Award. Penghargaan ini dirancang untuk membawa inovasi lokal ke dalam satu jaringan, bukan membiarkannya tersebar di berbagai fakultas dan tim.</p>
<h2>Industri, akademisi, dan dampak publik</h2>
<p>Ajar mengatakan ekosistem diperkuat melalui kemitraan dengan industri. Ia menyebut AI Center yang dibangun bersama Indosat dan NVIDIA sebagai contoh bagaimana universitas dapat bekerja dengan perusahaan teknologi dalam infrastruktur dan talenta AI. Ia juga bertemu dengan eksekutif yang memiliki anggaran untuk mengadopsi AI tetapi belum mendefinisikan dampak ekonomi yang ingin dicapai; keahlian akademisi dapat membantu mengidentifikasi persoalan terpenting dan kasus penggunaan yang tepat.</p>
<p>“Kami tahu teman-teman sudah banyak menciptakan solusi AI, tetapi kami akan mencoba membangunnya bersama dalam ekosistem KAGAMA AI agar lebih berdampak,” kata Ajar.</p>
<p>Forum juga menyoroti skala peluang. Pemerintah menargetkan ekonomi berbasis AI senilai US$360–400 miliar pada 2030, dengan adopsi AI oleh usaha kecil berpotensi menyumbang sekitar Rp910 triliun dan mendukung sekitar 510.000 lapangan kerja baru. Angka-angka itu disebut dalam diskusi sebagai konteks mengapa adopsi perlu disertai kapasitas dan hasil yang terukur.</p>
<h2>Etalase, bukan sekadar penghargaan</h2>
<p>KAGAMA AI berharap AI Center di UGM dapat menjadi etalase kasus penggunaan AI yang berhasil dari peneliti dan mahasiswa UGM. Tujuannya adalah lingkaran yang saling menguatkan: hasil yang terlihat menarik pertanyaan industri, kolaborasi industri memperkuat riset, dan riset yang lebih kuat memberi mahasiswa lebih banyak kesempatan mengerjakan persoalan nyata.</p>
<p>Forum ditutup dengan ajakan agar karya terbaik terus bergerak setelah penghargaan — melalui kolaborasi, kedekatan dengan persoalan nyata, dan fokus pada masyarakat sebagai penerima manfaat utama.</p>
<p><em>Sumber: <a href="https://teknologi.bisnis.com/read/20261211/84/2028904/kagama-ai-ingin-terlibat-lebih-intens-bangun-ekosistem-ai-terpadu-dan-berdampak">Bisnis.com</a>.</em></p>
"""

items = [
    item(
        "naraga-ai-maps-jakarta-2-5-million-buildings",
        "NARAGA: UGM's AI Maps 2.5 Million Jakarta Buildings in Months, Not Years",
        "2026-12-11 18:45:35",
        "A UGM geospatial AI platform helped model 2.5 million Jakarta buildings and 1,000 kilometres of roads, cutting a three-year manual job to less than six months.",
        ("Programme news", "programme-news"),
        [tag("sdg", "SDG 9 · Industry, innovation and infrastructure", "9"), tag("sdg", "SDG 11 · Sustainable cities and communities", "11"), tag("domain", "Industry"), tag("tech", "AI")],
        naraga_en,
        "https://jogja.suara.com/read/2026/12/11/184535/dosen-ugm-kembangkan-naraga-ai-yang-bisa-petakan-25-juta-bangunan-jakarta-dengan-cepat-dan-akurat",
        "en",
        5,
    ),
    item(
        "naraga-ai-petakan-2-5-juta-bangunan-jakarta-id",
        "NARAGA: AI UGM Memetakan 2,5 Juta Bangunan Jakarta dalam Hitungan Bulan",
        "2026-12-11 18:45:35",
        "Platform AI geospasial UGM membantu memodelkan 2,5 juta bangunan dan 1.000 kilometer jalan Jakarta, memangkas pekerjaan manual tiga tahun menjadi kurang dari enam bulan.",
        ("Programme news", "programme-news"),
        [tag("sdg", "SDG 9 · Industri, inovasi, dan infrastruktur", "9"), tag("sdg", "SDG 11 · Kota dan permukiman berkelanjutan", "11"), tag("domain", "Industry"), tag("tech", "AI")],
        naraga_id,
        "https://jogja.suara.com/read/2026/12/11/184535/dosen-ugm-kembangkan-naraga-ai-yang-bisa-petakan-25-juta-bangunan-jakarta-dengan-cepat-dan-akurat",
        "id",
        5,
    ),
    item(
        "ugm-kagama-ai-impact-awards-2026",
        "UGM and KAGAMA Award Three Applied AI Innovations at 2026 Impact Forum",
        "2026-12-11 16:13:00",
        "Cataract screening, an irrigation assistant, and a geospatial mapping platform took Bronze, Silver, and Gold at the UGM–KAGAMA AI Impact Forum & Awards 2026.",
        ("Events", "events"),
        [tag("sdg", "SDG 9 · Industry, innovation and infrastructure", "9"), tag("domain", "Health"), tag("domain", "Smart agriculture"), tag("tech", "AI")],
        awards_en,
        "https://jogja.suara.com/read/2026/12/11/161344/ugm-umumkan-tiga-inovasi-ai-terbaik-ada-aplikasi-deteksi-katarak-hingga-pemetaan-3d-kota",
        "en",
        4,
    ),
    item(
        "ugm-kagama-ai-impact-awards-2026-id",
        "UGM dan KAGAMA Beri Penghargaan untuk Tiga Inovasi AI Terapan 2026",
        "2026-12-11 16:13:00",
        "Penapisan katarak, asisten irigasi, dan platform pemetaan geospasial meraih Bronze, Silver, dan Gold dalam UGM–KAGAMA AI Impact Forum & Awards 2026.",
        ("Events", "events"),
        [tag("sdg", "SDG 9 · Industri, inovasi, dan infrastruktur", "9"), tag("domain", "Health"), tag("domain", "Smart agriculture"), tag("tech", "AI")],
        awards_id,
        "https://jogja.suara.com/read/2026/12/11/161344/ugm-umumkan-tiga-inovasi-ai-terbaik-ada-aplikasi-deteksi-katarak-hingga-pemetaan-3d-kota",
        "id",
        4,
    ),
    item(
        "ugm-ai-cataract-screening-phone-camera",
        "UGM Researchers Build AI That Screens Cataracts From a Phone Photo",
        "2026-12-11 22:04:00",
        "A UGM team uses YOLOv10 and OpenCV to flag possible cataract from a smartphone image, extending early screening to areas without an ophthalmologist.",
        ("AI4Health", "ai4health"),
        [tag("sdg", "SDG 3 · Good health and well-being", "3"), tag("domain", "Health"), tag("tech", "Computer Vision"), tag("tech", "AI")],
        cataract_en,
        "https://teknologi.bisnis.com/read/20261211/84/2028988/peneliti-ugm-punya-solusi-ai-yang-mampu-deteksi-katarak-lewat-kamera-hp",
        "en",
        4,
    ),
    item(
        "ai-ugm-penapis-katarak-kamera-ponsel-id",
        "Peneliti UGM Kembangkan AI Penapis Katarak Lewat Foto Kamera Ponsel",
        "2026-12-11 22:04:00",
        "Tim UGM memakai YOLOv10 dan OpenCV untuk menandai kemungkinan katarak dari foto ponsel, memperluas penapisan awal ke daerah tanpa dokter mata.",
        ("AI4Health", "ai4health"),
        [tag("sdg", "SDG 3 · Kesehatan yang baik dan kesejahteraan", "3"), tag("domain", "Health"), tag("tech", "Computer Vision"), tag("tech", "AI")],
        cataract_id,
        "https://teknologi.bisnis.com/read/20261211/84/2028988/peneliti-ugm-punya-solusi-ai-yang-mampu-deteksi-katarak-lewat-kamera-hp",
        "id",
        4,
    ),
    item(
        "ugm-ai-hydro-assistant-irrigation-papua-barat",
        "UGM's AI Hydro-Assistant Helps Irrigation Officers in West Papua",
        "2026-12-11 17:30:00",
        "SIPASI 2.0 adds an in-context AI assistant that explains river discharge, crop water demand, and distribution options for officers in Oransbari, West Papua.",
        ("AI4SmartAgriculture", "ai4smartagriculture"),
        [tag("sdg", "SDG 2 · Zero hunger", "2"), tag("sdg", "SDG 6 · Clean water and sanitation", "6"), tag("domain", "Smart agriculture"), tag("tech", "AI")],
        irrigation_en,
        "https://teknologi.bisnis.com/read/20261211/84/2028909/ugm-kembangkan-asisten-ai-untuk-bantu-petugas-irigasi-di-papua-barat",
        "en",
        4,
    ),
    item(
        "ai-hydro-assistant-ugm-irigasi-papua-barat-id",
        "AI Hydro-Assistant UGM Bantu Petugas Irigasi di Papua Barat",
        "2026-12-11 17:30:00",
        "SIPASI 2.0 menambahkan asisten AI in-context yang menjelaskan debit sungai, kebutuhan air tanaman, dan pilihan pembagian air bagi petugas di Oransbari, Papua Barat.",
        ("AI4SmartAgriculture", "ai4smartagriculture"),
        [tag("sdg", "SDG 2 · Tanpa kelaparan", "2"), tag("sdg", "SDG 6 · Air bersih dan sanitasi layak", "6"), tag("domain", "Smart agriculture"), tag("tech", "AI")],
        irrigation_id,
        "https://teknologi.bisnis.com/read/20261211/84/2028909/ugm-kembangkan-asisten-ai-untuk-bantu-petugas-irigasi-di-papua-barat",
        "id",
        4,
    ),
    item(
        "kagama-ai-connected-ai-ecosystem",
        "KAGAMA AI Moves to Build a More Connected and Impactful AI Ecosystem",
        "2026-12-11 17:19:00",
        "KAGAMA AI is linking alumni, academics, industry, and government through its annual forum and awards, with the UGM AI Center as a showcase for working use cases.",
        ("Partnerships", "partnerships"),
        [tag("sdg", "SDG 9 · Industry, innovation and infrastructure", "9"), tag("sdg", "SDG 17 · Partnerships for the goals", "17"), tag("domain", "Industry"), tag("tech", "AI")],
        kagama_en,
        "https://teknologi.bisnis.com/read/20261211/84/2028904/kagama-ai-ingin-terlibat-lebih-intens-bangun-ekosistem-ai-terpadu-dan-berdampak",
        "en",
        4,
    ),
    item(
        "kagama-ai-ekosistem-ai-terpadu-id",
        "KAGAMA AI Perkuat Ekosistem AI yang Terpadu dan Berdampak",
        "2026-12-11 17:19:00",
        "KAGAMA AI menghubungkan alumni, akademisi, industri, dan pemerintah melalui forum dan penghargaan tahunan, dengan AI Center UGM sebagai etalase kasus penggunaan yang berhasil.",
        ("Partnerships", "partnerships"),
        [tag("sdg", "SDG 9 · Industri, inovasi, dan infrastruktur", "9"), tag("sdg", "SDG 17 · Kemitraan untuk mencapai tujuan", "17"), tag("domain", "Industry"), tag("tech", "AI")],
        kagama_id,
        "https://teknologi.bisnis.com/read/20261211/84/2028904/kagama-ai-ingin-terlibat-lebih-intens-bangun-ekosistem-ai-terpadu-dan-berdampak",
        "id",
        4,
    ),
]

OUT.write_text(json.dumps(items, ensure_ascii=False, indent=2) + "\n")
print(f"wrote {len(items)} items to {OUT}")

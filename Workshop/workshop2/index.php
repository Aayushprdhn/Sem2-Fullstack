<?php
$featuredCourses = [
	[
		"title" => "Python",
		"description" => "Learn how Python works and build core programming logic.",
		"image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSMKRChBhpV0kgBR24qyVb0Z5KB0YEbGxRWQu2RRI7kuw&s=10",
		"alt" => "Python programming language logo",
		"category" => [
			"name" => "Programming",
			"length" => "6 weeks"
		],
		"topics" => ["Python workflow", "Python libraries"]
	],
	[
		"title" => "HTML & CSS",
		"description" => "Build clean, responsive pages using semantic HTML and CSS layouts.",
		"image" => "https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?auto=format&fit=crop&w=600&q=80",
		"alt" => "Web development workspace with notebook and laptop",
		"category" => [
			"name" => "Web Design",
			"length" => "5 weeks"
		],
		"topics" => []
	],
	[
		"title" => "Data Science with NumPy",
		"description" => "Work with multi-dimensional arrays, vectorized math, and matrix operations.",
		"image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80",
		"alt" => "Data analytics charts and code on a display",
		"category" => [
			"name" => "Data & AI",
			"length" => "8 weeks"
		],
		"topics" => ["Array creation & shapes", "Broadcasting & linear algebra"]
	]
];

$courseSummaries = array_map(
	fn($course) => $course["title"] . " (" . $course["category"]["length"] . ")",
	$featuredCourses
);

$totalWeeks = array_reduce(
	$featuredCourses,
	fn($total, $course) => $total + (int) $course["category"]["length"],
	0
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Padha Babu</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<div class="container header-bar">
			<h1>Padha Babu</h1>
			<nav aria-label="Main Navigation">
				<ul>
					<li><a href="#courses">Courses</a></li>
					<li><a href="#tutorials">Tutorials</a></li>
					<li><a href="#announcements">Announcements</a></li>
					<li><a href="#contact">Contact</a></li>
				</ul>
			</nav>
		</div>
	</header>

	<div class="container layout">
		<main>
			<section id="courses">
				<h2>Courses</h2>
				<div class="course-grid">
					<?php foreach ($featuredCourses as $index => $course): ?>
						<article class="card<?= $index === 0 ? ' featured' : '' ?>">
							<h3><?= htmlspecialchars($course["title"], ENT_QUOTES, 'UTF-8') ?></h3>
							<p><?= htmlspecialchars($course["description"], ENT_QUOTES, 'UTF-8') ?></p>
							<?php if (!empty($course["topics"])): ?>
								<ul>
									<?php foreach ($course["topics"] as $topic): ?>
										<li><?= htmlspecialchars($topic, ENT_QUOTES, 'UTF-8') ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<span class="category"><?= htmlspecialchars($course["category"]["name"], ENT_QUOTES, 'UTF-8') ?></span>
							<figure>
								<img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, 'UTF-8') ?>">
								<figcaption>Figure <?= $index + 1 ?>: <?= htmlspecialchars($course["title"], ENT_QUOTES, 'UTF-8') ?>.</figcaption>
							</figure>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="course-overview">
					<h3>Course at a glance</h3>
					<ul>
						<?php foreach ($courseSummaries as $summary): ?>
							<li><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<?php
				echo "<p>Total study time: " . htmlspecialchars((string) $totalWeeks, ENT_QUOTES, 'UTF-8') . " weeks</p>";
				?>
			</section>

			<section id="tutorials">
				<h2>Tutorials</h2>
				<article>
					<h3>Python Video Tutorial</h3>
					<p>Step-by-step introduction to Python fundamentals.</p>
					<iframe width="560" height="315" src="https://www.youtube.com/embed/kqtD5dpn9C8" title="Python Tutorial" allowfullscreen></iframe>
				</article>

				<article>
					<h3>Sample Lecture Clip</h3>
					<figure>
						<video controls>
							<source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4" type="video/mp4">
						</video>
						<figcaption>Figure 4: Recorded lecture clip.</figcaption>
					</figure>
				</article>

				<article>
					<h3>Quick Audio Summary</h3>
					<figure>
						<audio controls>
							<source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
						</audio>
						<figcaption>Figure 5: Revision audio summary.</figcaption>
					</figure>
				</article>
			</section>
		</main>

		<aside id="announcements">
			<h2>Announcements</h2>
			<article>
				<h3>Nov 10: New Topics Uploaded</h3>
				<p>Updated notes on Python libraries.</p>
			</article>
			<article>
				<h3>Nov 11: NumPy Tutorials</h3>
				<p>New tutorials on NumPy uploaded.</p>
			</article>
		</aside>
	</div>

	<footer id="contact">
		<div class="container">
			<p>Padha Babu &bull; Student Learning Resource Platform &bull; support@padhababu.edu</p>
		</div>
	</footer>
</body>
</html>
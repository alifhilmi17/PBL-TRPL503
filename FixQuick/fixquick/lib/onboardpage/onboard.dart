import 'package:fixquick/authpage/login.dart';
import 'package:flutter/material.dart';
// import 'package:flutter_svg/flutter_svg.dart';

class OnboardingSc extends StatefulWidget {
  const OnboardingSc({Key? key}) : super(key: key);

  @override
  State<OnboardingSc> createState() => _OnboardingScState();
}

class _OnboardingScState extends State<OnboardingSc> {
  late PageController _pageController;

  int _pageIndex = 0;

  @override
  void initState() {
    _pageController = PageController(initialPage: 0);
    super.initState();
  }

  @override
  void dispose() {
    _pageController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            children: [
              Expanded(
                child: PageView.builder(
                  itemCount: demo_data.length,
                  controller: _pageController,
                  onPageChanged: (index) {
                    setState(() {
                      _pageIndex = index;
                    });
                  },
                  itemBuilder: (context, index) => OnboardContent(
                    image: demo_data[index].image,
                    title: demo_data[index].title,
                    description: demo_data[index].description,
                  ),
                ),
              ),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: List.generate(
                      demo_data.length,
                      (index) => Padding(
                        padding: const EdgeInsets.only(right: 4),
                        child: DotIndicator(
                          isActive: index == _pageIndex,
                        ),
                      ),
                    ),
                  ),
                  SizedBox(
                    height: 43,
                    width: 43,
                    child: ElevatedButton(
                      onPressed: () {
                        if (_pageIndex < demo_data.length - 1) {
                          _pageController.nextPage(
                            duration: const Duration(milliseconds: 300),
                            curve: Curves.ease,
                          );
                        } else {
                          Navigator.pushReplacement(
                            context,
                            MaterialPageRoute(
                                builder: (context) => const loginpage()),
                          );
                        }
                      },
                      style: ElevatedButton.styleFrom(
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10),),
                        backgroundColor:const Color(0XFFd8d8da),
                      ),
                      // child: SvgPicture.asset(
                      //   "assets/icon/arrow-right-line.svg",
                      //   fit: BoxFit.contain,
                      //   colorFilter: const ColorFilter.mode(
                      //       Colors.black, BlendMode.srcIn),
                      // ),
                      child: Image.asset(
                        "assets/icon/vector-forward.png",
                        fit: BoxFit.contain,
                      ),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class DotIndicator extends StatelessWidget {
  const DotIndicator({
    super.key,
    this.isActive = false,
  });

  final bool isActive;

  @override
  Widget build(BuildContext context) {
    return AnimatedContainer(
      duration: const Duration(milliseconds: 300),
      height: isActive ? 12 : 4,
      width: 4,
      decoration: BoxDecoration(
        color: isActive
            ? const Color(0xFFd8d8da)
            : const Color(0xFFa4a4a6).withOpacity(0.4),
        borderRadius: const BorderRadius.all(
          Radius.circular(21),
        ),
      ),
    );
  }
}

class Onboard {
  final String image, title, description;

  Onboard(
      {required this.image, required this.title, required this.description});
}

// ignore: non_constant_identifier_names
final List<Onboard> demo_data = [
  Onboard(
    image: "assets/image/home.jpg",
    title: "Find the item you've \nbeen looking for",
    description:
        "Here you'll see rich variatied of goods, carefully classification",
  ),
  Onboard(
    image: "assets/image/home.jpg",
    title: "Find the item you've \nbeen looking for",
    description:
        "Here you'll see rich variatied of goods, carefully classification",
  ),
  Onboard(
    image: "assets/image/home.jpg",
    title: "Find the item you've \nbeen looking for",
    description:
        "Here you'll see rich variatied of goods, carefully classification",
  ),
  Onboard(
    image: "assets/image/home.jpg",
    title: "Find the item you've \nbeen looking for",
    description:
        "Here you'll see rich variatied of goods, carefully classification",
  )
];

class OnboardContent extends StatelessWidget {
  const OnboardContent({
    super.key,
    required this.image,
    required this.title,
    required this.description,
  });

  final String image, title, description;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(
          horizontal: 20), // Menambahkan padding horizontal
      child: Column(
        children: [
          const Spacer(),
          Image.asset(
            image,
            height: 250,
          ),
          const Spacer(),
          Text(
            title,
            textAlign: TextAlign.center,
            style: Theme.of(context)
                .textTheme
                .headlineSmall!
                .copyWith(fontWeight: FontWeight.w500),
          ),
          const SizedBox(
            height: 16,
          ),
          Text(
            description,
            textAlign: TextAlign.center,
            style: Theme.of(context).textTheme.bodyLarge,
          ),
          const Spacer(),
        ],
      ),
    );
  }
}

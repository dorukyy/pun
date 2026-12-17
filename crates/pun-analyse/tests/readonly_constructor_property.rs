use std::path::Path;

// PHPStan's rememberConstructorScope keeps the types a readonly property is assigned in the
// constructor: a readonly property with a broad native type reads with the constructor parameter's
// PHPDoc type in instance methods. A plain property keeps the native type.
#[test]
fn readonly_constructor_property_keeps_constructor_param_type() {
    let root =
        Path::new(env!("CARGO_MANIFEST_DIR")).join("tests/fixtures/readonly-constructor-property");
    let mut project = pun_analyse::Project::new(vec![root.join("readonly.php")], vec![]);
    project.level = 6;
    project.php_version = pun_analyse::PhpVersion::from_id(80500);
    let got: Vec<_> = pun_analyse::run(&project)
        .unwrap()
        .into_iter()
        .map(|e| (e.line, e.identifier, e.message))
        .collect();
    let want = vec![
        (
            12,
            "missingType.iterableValue".to_string(),
            "Property ReadonlyConstructorProperty\\Reader::$items type has no value type specified in iterable type array.".to_string(),
        ),
        (26, "phpstan.dumpType".to_string(), "Dumped type: Closure(string): list<int>".to_string()),
        (27, "phpstan.dumpType".to_string(), "Dumped type: list<string>".to_string()),
        (
            34,
            "missingType.iterableValue".to_string(),
            "Property ReadonlyConstructorProperty\\Bundle::$items type has no value type specified in iterable type array.".to_string(),
        ),
        (48, "phpstan.dumpType".to_string(), "Dumped type: Closure(string): list<int>".to_string()),
        (49, "phpstan.dumpType".to_string(), "Dumped type: list<string>".to_string()),
        (
            56,
            "missingType.iterableValue".to_string(),
            "Property ReadonlyConstructorProperty\\Mutable::$items type has no value type specified in iterable type array.".to_string(),
        ),
        (70, "phpstan.dumpType".to_string(), "Dumped type: Closure".to_string()),
        (71, "phpstan.dumpType".to_string(), "Dumped type: array".to_string()),
    ];
    assert_eq!(got, want);
}

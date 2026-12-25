FROM maven:3.9-eclipse-temurin-21 AS build
WORKDIR /app
COPY pom.xml .
COPY src src
RUN mvn -B package
FROM eclipse-temurin:21-jre-alpine
COPY --from=build /app/target/product-api-spring-1.0.jar /app.jar
ADD --chmod=644 https://github.com/open-telemetry/opentelemetry-java-instrumentation/releases/download/v2.10.0/opentelemetry-javaagent.jar /otel.jar
EXPOSE 8080
ENTRYPOINT ["java","-jar","/app.jar"]
